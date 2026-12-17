<?php

class AdminNewsController
{
    private $authController;
    private $newsRepository;

    public function __construct($authController, $newsRepository)
    {
        $this->authController = $authController;
        $this->newsRepository = $newsRepository;
    }

    public function index()
    {
        // admin auth
        $this->authController->requireAdmin();

        $message = null;

        if (isset($_GET['saved'])) {
            $message = ['type' => 'success', 'text' => 'News article saved.'];
        }

        if (isset($_GET['deleted'])) {
            $message = ['type' => 'success', 'text' => 'News article deleted.'];
        }

        $form = [
            'news_id' => '',
            'title' => '',
            'body' => '',
            'image' => '',
            'published_at' => '',
            'status' => 'draft'
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['delete_news'])) {
                $error = $this->deleteNews();

                if ($error === '') {
                    $this->redirect('/cinema/views/admin/news.php?deleted=1');
                }

                $message = ['type' => 'error', 'text' => $error];
            } elseif (isset($_POST['save_news'])) {
                $error = $this->saveNews();

                if ($error === '') {
                    $this->redirect('/cinema/views/admin/news.php?saved=1');
                }

                $message = ['type' => 'error', 'text' => $error];

                // gem hvad der blev indtastet i form, så vi kan vise det igen i form hvis der er fejl.
                $form = [
                    'news_id' => trim($_POST['news_id'] ?? ''),
                    'title' => trim($_POST['title'] ?? ''),
                    'body' => trim($_POST['body'] ?? ''),
                    'image' => trim($_POST['image'] ?? ''),
                    'published_at' => $_POST['published_at'] ?? '',
                    'status' => $_POST['status'] ?? 'draft'
                ];
            }
        } elseif (isset($_GET['edit'])) {

            // hent data fra db og fyld form med det.
            $article = $this->newsRepository->getAdminNewsById((int) $_GET['edit']);

            if ($article) {
                $form = [
                    'news_id' => $article->getNewsId(),
                    'title' => $article->getTitle(),
                    'body' => $article->getBody(),
                    'image' => $article->getImage() ?? '',
                    'published_at' => date('Y-m-d\TH:i', strtotime($article->getPublishedAt())),
                    'status' => $article->getStatus()
                ];
            } else {
                $message = ['type' => 'error', 'text' => 'That article could not be found.'];
            }
        }

        // hent alle artikler til admin oversigten.
        $articles = $this->newsRepository->getAdminNews();

        return [
            'form' => $form,
            'isEditing' => ($form['news_id'] ?? '') !== '',
            'articles' => $articles,
            'message' => $message
        ];
    }

    // returnere en fejlbesked hvis der er fejl, ellers en tom string.

    private function saveNews()
    {
        $newsId = trim($_POST['news_id'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $body = trim($_POST['body'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $publishedAt = $_POST['published_at'] ?? '';
        $status = $_POST['status'] ?? 'draft';

        if ($title === '' || $body === '' || $publishedAt === '') {
            return "Please fill in all required fields.";
        }

        if ($status !== 'draft' && $status !== 'published') {
            return "Please choose a valid status.";
        }

        // samme som i db.
        if (strlen($title) > 150 || strlen($image) > 255) {
            return "The title or the image path is too long.";
        }

        $timestamp = strtotime($publishedAt);

        if ($timestamp === false) {
            return "Please enter a valid publication date.";
        }

        // tom news id = ny news.
        if ($newsId === '') {
            $newsId = null;
        } else {
            $newsId = (int) $newsId;

            if (!$this->newsRepository->getAdminNewsById($newsId)) {
                return "That article could not be found.";
            }
        }

        // hvis ingen billede er valgt.
        if ($image === '') {
            $image = null;
        }

        try {
            $this->newsRepository->saveNews(
                $title,
                $body,
                $image,
                date('Y-m-d H:i:s', $timestamp),
                $status,
                $newsId
            );
        } catch (Exception $e) {
            error_log($e->getMessage());
            return "Could not save the news article.";
        }

        return '';
    }

    private function deleteNews()
    {
        $newsId = (int) ($_POST['news_id'] ?? 0);

        try {
            $deleted = $this->newsRepository->deleteNews($newsId);
        } catch (Exception $e) {
            error_log($e->getMessage());
            return "Could not delete the news article.";
        }

        if (!$deleted) {
            return "Could not delete the news article.";
        }

        return '';
    }

    private function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}
