<?php

require_once __DIR__ . '/../app/bootstrap.php';

$newsId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$newsId) {
    http_response_code(404);
    exit("News article not found.");
}

$newsData = $newsController->index($newsId);

extract($newsData);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($news->getTitle()) ?> | BSCinema</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/news.css">
</head>

<body>

    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>

    <main class="newsArticlePage">

        <a href="../index.php#blogs" class="newsBackLink">
            &larr; Back to news
        </a>

        <article class="newsArticle">

            <?php if (!empty($news->getImage())): ?>
                <div class="newsArticleImage">
                    <img src="/cinema/<?= htmlspecialchars($news->getImage()) ?>"
                        alt="<?= htmlspecialchars($news->getTitle()) ?>">
                </div>
            <?php endif; ?>

            <div class="newsArticleContent">

                <p class="newsArticleDate">
                    BSCinema News -
                    <?= date('d/m/Y', strtotime($news->getPublishedAt())) ?>
                </p>

                <h1>
                    <?= htmlspecialchars($news->getTitle()) ?>
                </h1>

                <div class="newsArticleBody">
                    <?= nl2br(htmlspecialchars($news->getBody())) ?>
                </div>

            </div>

        </article>

    </main>

    <?php require __DIR__ . '/../views/partials/footer.php'; ?>

</body>

</html>