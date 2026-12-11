<?php

require_once __DIR__ . '/../../app/bootstrap.php';

$newsData = $adminNewsController->index();

extract($newsData);

?>
<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>News - BSCinema Admin</title>

    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/styleAdmin.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap"
        rel="stylesheet">
</head>


<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/../partials/nav.php'; ?>
    </div>
    <div class="adminContent">
        <?php require __DIR__ . '/../partials/admin-sidebar.php'; ?>
        <section class="admin-section">
            <h2><?= $isEditing ? 'Edit news article' : 'Create news article' ?></h2>

            <?php if ($message): ?>
                <p class="admin-<?= $message['type'] ?>">
                    <?= htmlspecialchars($message['text']) ?>
                </p>
            <?php endif; ?>

            <form method="POST" class="admin-form">
                <?php if ($isEditing): ?>
                    <input type="hidden" name="news_id" value="<?= (int) $form['news_id'] ?>">
                <?php endif; ?>

                <label for="title">Title</label>
                <input type="text" id="title" name="title" maxlength="150" required
                    value="<?= htmlspecialchars($form['title']) ?>">

                <label for="body">Article</label>
                <textarea id="body" name="body" rows="8" required><?= htmlspecialchars($form['body']) ?></textarea>

                <label for="image">Image path</label>
                <input type="text" id="image" name="image" maxlength="255"
                    value="<?= htmlspecialchars($form['image']) ?>" placeholder="/cinema/assets/media/news-image.jpg">

                <label for="published_at">Publication date</label>
                <input type="datetime-local" id="published_at" name="published_at" required
                    value="<?= htmlspecialchars($form['published_at']) ?>">

                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="draft" <?= $form['status'] === 'draft' ? 'selected' : '' ?>>
                        Draft
                    </option>
                    <option value="published" <?= $form['status'] === 'published' ? 'selected' : '' ?>>
                        Published
                    </option>
                </select>

                <div class="admin-form-actions">
                    <button type="submit" name="save_news">
                        <?= $isEditing ? 'Save changes' : 'Create article' ?>
                    </button>

                    <?php if ($isEditing): ?>
                        <a href="news.php">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="admin-section">
            <h2>All articles</h2>

            <div class="news-admin-list">
                <?php if (!empty($articles)): ?>
                    <?php foreach ($articles as $article): ?>
                        <article class="news-admin-item">

                            <div class="news-admin-info">
                                <h3><?= htmlspecialchars($article->getTitle()) ?></h3>

                                <p>
                                    <?= htmlspecialchars($article->getStatus()) ?>
                                    ·
                                    <?= htmlspecialchars(date('d/m/Y H:i', strtotime($article->getPublishedAt()))) ?>
                                </p>
                            </div>

                            <div class="news-admin-actions">
                                <a href="news.php?edit=<?= (int) $article->getNewsId() ?>">
                                    Edit
                                </a>

                                <form method="POST" onsubmit="return confirm('Delete this news article?');">

                                    <input type="hidden" name="news_id" value="<?= (int) $article->getNewsId() ?>">

                                    <button type="submit" name="delete_news">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No news articles yet.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>

</html>