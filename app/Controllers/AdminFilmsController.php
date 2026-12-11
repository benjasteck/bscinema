<?php

class AdminFilmsController
{
    private $authController;
    private $filmRepository;
    private $showingRepository;

    public function __construct($authController, $filmRepository, $showingRepository)
    {
        $this->authController = $authController;
        $this->filmRepository = $filmRepository;
        $this->showingRepository = $showingRepository;
    }

    public function index()
    {
        // Only admins are allowed on this page.
        $this->authController->requireAdmin();


        $message = null;
        if (isset($_GET['saved'])) {
            $message = ['type' => 'success', 'text' => 'Film saved.'];
        }

        if (isset($_GET['deleted'])) {
            $message = ['type' => 'success', 'text' => 'Film deleted.'];
        }
        if (isset($_GET['genre_saved'])) {
            $message = ['type' => 'success', 'text' => 'Genre saved.'];
        }

        if (isset($_GET['genre_deleted'])) {
            $message = ['type' => 'success', 'text' => 'Grene deleted.'];
        }
        $editingFilmId = null;
        $filmData = [
            'film_id' => '',
            'title' => '',
            'description' => '',
            'trailer_url' => '',
            'poster' => '',
            'length_mins' => '',
            'age_rating' => '',
            'rating' => '',
            'premiere' => ''
        ];

        $selectedGenres = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_film'])) {
                $error = $this->deleteFilm();

                if ($error === '') {
                    $this->redirect('/cinema/views/adminpages/filmsAdmin.php?deleted=1');
                }

                $message = ['type' => 'error', 'text' => $error];
            } elseif (isset($_POST['save_film'])) {
                $error = $this->saveFilm();

                if ($error === '') {
                    $this->redirect('/cinema/views/adminpages/filmsAdmin.php?saved=1');
                }

                $message = ['type' => 'error', 'text' => $error];

                // Keep what the admin typed so nothing is lost.
                $filmData = [
                    'film_id' => trim($_POST['film_id'] ?? ''),
                    'title' => trim($_POST['title'] ?? ''),
                    'description' => trim($_POST['description'] ?? ''),
                    'trailer_url' => trim($_POST['trailer_url'] ?? ''),
                    'poster' => trim($_POST['poster'] ?? ''),
                    'length_mins' => trim($_POST['length_mins'] ?? ''),
                    'age_rating' => trim($_POST['age_rating'] ?? ''),
                    'rating' => trim($_POST['rating'] ?? ''),
                    'premiere' => $_POST['premiere'] ?? ''
                ];
                $selectedGenres = array_map('intval', $_POST['genres'] ?? []);
            } elseif (isset($_POST['add_genre'])) {
                $error = $this->addGenre();

                if ($error === '') {
                    $this->redirect('/cinema/views/adminpages/filmsAdmin.php?genre_added=1');
                }

                $message = ['type' => 'error', 'text' => $error];
            } elseif (isset($_POST['delete_genre'])) {
                $error = $this->deleteGenre();

                if ($error === '') {
                    $this->redirect('/cinema/views/adminpages/filmsAdmin.php?genre_deleted=1');
                }

                $message = ['type' => 'error', 'text' => $error];
            }
        }

        if (isset($_GET['edit'])) {
            // Fill the form with the film that is being edited.
            $film = $this->filmRepository->getFilmById((int) $_GET['edit']);

            if ($film) {
                // Form state only — not a domain object turned into an array for display
                $filmData = [
                    'film_id' => $film->getFilmId(),
                    'title' => $film->getTitle(),
                    'description' => $film->getDescription() ?? '',
                    'trailer_url' => $film->getTrailerUrl() ?? '',
                    'poster' => $film->getPoster() ?? '',
                    'length_mins' => $film->getLengthMins() ?? '',
                    'age_rating' => $film->getAgeRating() ?? '',
                    'rating' => $film->getRating() ?? '',
                    'premiere' => $film->getPremiere() ?? '',
                ];
                $editingFilmId = $film->getFilmId();
                $selectedGenres = $this->filmRepository->getFilmGenreIds($editingFilmId);
            } else {
                $message = ['type' => 'error', 'text' => 'That film could not be found.'];
            }
        }
        $films = $this->filmRepository->getAllFilms();
        $genres = $this->filmRepository->getAllGenres();

        return [
            'filmData' => $filmData,
            'selectedGenres' => $selectedGenres,
            'editingFilmId' => $editingFilmId,
            'isEditing' => $editingFilmId !== null,
            'films' => $films,
            'genres' => $genres,
            'message' => $message
        ];
    }
    private function deleteFilm(): string
    {
        $filmId = (int) ($_POST['film_id'] ?? 0);

        if ($filmId <= 0) {
            return "Could not delete the film.";
        }

        try {
            if ($this->showingRepository->hasShowingsForFilm($filmId)) {
                return "This film has active showings and cannot be deleted.";
            }

            $deleted = $this->filmRepository->deleteFilm($filmId);
        } catch (Exception $e) {
            error_log($e->getMessage());
            return "Could not delete the film.";
        }

        if (!$deleted) {
            return "Could not delete the film.";
        }

        return '';
    }

    private function saveFilm()
    {
        $filmId = trim($_POST['film_id'] ?? '');

        $filmData = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'trailer_url' => trim($_POST['trailer_url'] ?? ''),
            'poster' => trim($_POST['poster'] ?? ''),
            'length_mins' => trim($_POST['length_mins'] ?? ''),
            'age_rating' => trim($_POST['age_rating'] ?? ''),
            'rating' => trim($_POST['rating'] ?? ''),
            'premiere' => trim($_POST['premiere'] ?? '')
        ];

        $genreIds = array_values(array_unique(array_filter(
            array_map('intval', $_POST['genres'] ?? []),
            fn($id) => $id > 0
        )));

        if ($filmData['title'] === '' || $filmData['description'] === '' || $filmData['length_mins'] === '' || $filmData['age_rating'] === '') {
            return "Please fill in all required fields.";
        }

        if (strlen($filmData['title']) > 50 || strlen($filmData['description']) > 255) {
            return "The title or description is too long.";
        }

        if (!filter_var($filmData['length_mins'], FILTER_VALIDATE_INT) || (int) $filmData['length_mins'] <= 0) {
            return "Please enter a valid film length in minutes.";
        }

        if (!filter_var($filmData['age_rating'], FILTER_VALIDATE_INT) || (int) $filmData['age_rating'] < 0) {
            return "Please enter a valid age rating.";
        }

        if ($filmData['rating'] !== '' && (!is_numeric($filmData['rating']) || (float) $filmData['rating'] < 0 || (float) $filmData['rating'] > 5)) {
            return "Rating must be between 0 and 5.";
        }

        $existingFilmId = null;
        if ($filmId !== '') {
            $existingFilmId = (int) $filmId;

            if (!$this->filmRepository->getFilmById($existingFilmId)) {
                return "That film could not be found.";
            }
        }

        $film = new Film(
            $existingFilmId,
            $filmData['title'],
            $filmData['description'],
            $filmData['trailer_url'] !== '' ? $filmData['trailer_url'] : null,
            $filmData['poster'] !== '' ? $filmData['poster'] : null,
            $filmData['length_mins'] !== '' ? (int) $filmData['length_mins'] : null,
            $filmData['age_rating'] !== '' ? (int) $filmData['age_rating'] : null,
            $filmData['rating'] !== '' ? (float) $filmData['rating'] : null,
            $filmData['premiere'] !== '' ? $filmData['premiere'] : null
        );
        $savedFilmId = $this->filmRepository->save($film, $genreIds);

        if (!$savedFilmId) {
            return "Could not save the film.";
        }

        return '';
    }
    private function addGenre()
    {
        $name = trim($_POST['genre_name'] ?? '');

        if ($name === '') {
            return "Please enter a genre name.";
        }

        if (strlen($name) > 50) {
            return "The genre name is too long.";
        }

        try {
            $this->filmRepository->addGenre($name);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            return "Could not add the genre.";
        }

        return '';
    }

    private function deleteGenre()
    {
        $genreId = (int) ($_POST['genre_id'] ?? 0);

        if ($genreId <= 0) {
            return "Please select a valid genre to delete.";
        }

        try {
            $this->filmRepository->deleteGenre($genreId);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            return "Could not delete the genre.";
        }

        return '';
    }

    private function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}
