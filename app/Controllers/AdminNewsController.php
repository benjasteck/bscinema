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
        // Only admins are allowed on this page.
        $this->authController->requireAdmin();

        // The message shown at the top of the page (or null for no message).
        $message = null;

        if (isset($_GET['saved'])) {
            $message = ['type' => 'success', 'text' => 'News article saved.'];
        }

        if (isset($_GET['deleted'])) {
            $message = ['type' => 'success', 'text' => 'News article deleted.'];
        }

        // The form starts empty, ready to create a new article.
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

                // Show what the admin typed so nothing is lost.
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

            // Fill the form with the article that is being edited.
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

        // The list of all articles (News objects).
        $articles = $this->newsRepository->getAdminNews();

        return [
            'form' => $form,
            'isEditing' => ($form['news_id'] ?? '') !== '',
            'articles' => $articles,
            'message' => $message
        ];
    }

    // ------------------------------------------------------------------
    // Each method returns an error message, or '' if it worked.
    // ------------------------------------------------------------------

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

        // Same limits as the database columns.
        if (strlen($title) > 150 || strlen($image) > 255) {
            return "The title or the image path is too long.";
        }

        $timestamp = strtotime($publishedAt);

        if ($timestamp === false) {
            return "Please enter a valid publication date.";
        }

        // An empty news_id means we are creating a new article.
        if ($newsId === '') {
            $newsId = null;
        } else {
            $newsId = (int) $newsId;

            if (!$this->newsRepository->getAdminNewsById($newsId)) {
                return "That article could not be found.";
            }
        }

        // No image is stored as NULL.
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

    // After a save or delete we redirect back to the page, so that
    // refreshing the browser does not submit the form a second time.
    private function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}
