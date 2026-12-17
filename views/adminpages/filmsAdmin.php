<?php

require_once __DIR__ . '/../../app/bootstrap.php';

$filmsData = $adminFilmsController->index();

extract($filmsData);

$currentPage = 'films';

?>
<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">


    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/styleAdmin.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap"
        rel="stylesheet">
    <script src="/cinema/assets/js/adventureEventExpander.js" defer></script>
</head>


<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/../partials/nav.php'; ?>
    </div>
    <div class="adminContent">
        <?php require __DIR__ . '/../partials/admin-sidebar.php'; ?>
        <section class="admin-section">
            <main class="admin-content">








                <section class="admin-section">
                    <?php if (!empty($message)): ?>
                        <p
                            class="<?= (is_array($message) ? ($message['type'] ?? '') : '') === 'error' ? 'error-message' : 'success-message' ?>">
                            <?= htmlspecialchars(is_array($message) ? ($message['text'] ?? '') : (string) $message) ?>
                        </p>
                    <?php endif; ?>
                    <h2>
                        <?= $editingFilmId ? 'Edit film' : 'Add a film' ?>
                    </h2>

                    <form method="POST" class="admin-form">

                        <?php if ($editingFilmId): ?>
                            <input type="hidden" name="film_id" value="<?= (int)$editingFilmId ?>">
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="title">Film title *</label>
                            <input type="text" id="title" name="title" maxlength="50" required
                                value="<?= htmlspecialchars($filmData['title'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" maxlength="255"
                                required><?= htmlspecialchars($filmData['description'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="trailer_url">Trailer URL</label>
                            <input type="url" id="trailer_url" name="trailer_url"
                                value="<?= htmlspecialchars($filmData['trailer_url'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label for="poster">Poster path / URL</label>
                            <input type="text" id="poster" name="poster"
                                value="<?= htmlspecialchars($filmData['poster'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label for="length_mins">Length in minutes *</label>
                            <input type="number" id="length_mins" name="length_mins" min="1" required
                                value="<?= htmlspecialchars($filmData['length_mins'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label for="age_rating">Age rating *</label>
                            <input type="number" id="age_rating" name="age_rating" min="0" required
                                value="<?= htmlspecialchars($filmData['age_rating'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label for="rating">Rating (0–5)</label>
                            <input type="number" id="rating" name="rating" min="0" max="5" step="0.1"
                                value="<?= htmlspecialchars($filmData['rating'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label for="premiere">Premiere date</label>
                            <input type="date" id="premiere" name="premiere"
                                value="<?= htmlspecialchars($filmData['premiere'] ?? '') ?>">
                        </div>




                        <div class="form-group">
                            <label>Genres</label>

                            <div class="genre-options">

                                <?php foreach ($genres as $genre): ?>

                                    <label>
                                        <input type="checkbox" name="genres[]" value="<?= (int)$genre->getGenreId() ?>" <?= in_array(
                                                                                                                            $genre->getGenreId(),
                                                                                                                            $selectedGenres
                                                                                                                        ) ? 'checked' : '' ?>>

                                        <?= htmlspecialchars($genre->getName()) ?>
                                    </label>

                                <?php endforeach; ?>

                            </div>
                        </div>


                        <button type="submit" name="save_film" class="filmButton">
                            <?= $editingFilmId ? 'Update film' : 'Add film' ?>
                        </button>

                        <?php if ($editingFilmId): ?>
                            <a href="filmsAdmin.php">Cancel editing</a>
                        <?php endif; ?>

                    </form>

                </section>




                <section class="admin-section">

                    <h2>Film catalogue</h2>

                    <div class="film-admin-list">

                        <?php if (!empty($films)): ?>

                            <?php foreach ($films as $film): ?>

                                <div class="film-admin-item">

                                    <?php if (!empty($film->getPoster())): ?>
                                        <img src="<?= ($film->getPoster()) ?>" alt="<?= htmlspecialchars($film->getTitle()) ?>">
                                    <?php endif; ?>

                                    <div class="film-admin-info">

                                        <h3>
                                            <?= htmlspecialchars($film->getTitle()) ?>
                                        </h3>

                                        <p>
                                            <?= (int)$film->getLengthMins() ?> minutes
                                            · <?= (int)$film->getAgeRating() ?>+
                                            · <?= $film->getRating() !== null
                                                    ? htmlspecialchars($film->getRating()) . '/5'
                                                    : 'No rating' ?>
                                        </p>

                                        <p>
                                            <?= htmlspecialchars($film->getDescription()) ?>
                                        </p>

                                    </div>

                                    <div class="film-admin-actions">

                                        <a href="/cinema/views/adminpages/filmsAdmin.php?edit=<?= (int)$film->getFilmId() ?>">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this film?');">

                                            <input type="hidden" name="film_id" value="<?= (int)$film->getFilmId() ?>">

                                            <button type="submit" name="delete_film">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p>No films have been added yet.</p>

                        <?php endif; ?>

                    </div>

                </section>



                <section class="admin-section">

                    <h2>Manage genres</h2>

                    <form method="POST" class="genre-add-form">

                        <div class="form-group">
                            <label for="genre_name">New genre</label>

                            <input type="text" id="genre_name" name="genre_name" maxlength="30"
                                placeholder="e.g. Action" required>
                        </div>

                        <button type="submit" name="add_genre">
                            Add genre
                        </button>

                    </form>

                    <div class="genre-admin-list">

                        <?php foreach ($genres as $genre): ?>

                            <div class="genre-admin-item">

                                <span>
                                    <?= htmlspecialchars($genre->getName()) ?>
                                </span>

                                <form method="POST"
                                    onsubmit="return confirm('Delete this genre? Its film associations will also be removed.');">

                                    <input type="hidden" name="genre_id" value="<?= (int)$genre->getGenreId() ?>">

                                    <button type="submit" name="delete_genre">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        <?php endforeach; ?>

                        <?php if (empty($genres)): ?>
                            <p>No genres have been created yet.</p>
                        <?php endif; ?>

                    </div>

                </section>

            </main>

        </section>
    </div>
</body>

</html>