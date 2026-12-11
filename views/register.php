<?php

require_once __DIR__ . '/../app/bootstrap.php';

$registerData = $registerController->index();

extract($registerData);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | BSCinema</title>
    <link rel="stylesheet" href="../assets/css/register.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>
    <main class="register-page">
        <div class="register-container">

            <div class="register-decoration">
                <h2>Make every movie night <span>count.</span></h2>
                <p>
                    Create your BSCinema account to manage your bookings,
                    collect points and enjoy exclusive member benefits.
                </p>
            </div>

            <div class="register-card">

                <div class="register-heading">
                    <span class="register-eyebrow">JOIN BSCINEMA</span>
                    <h1>Create account</h1>
                    <p>Become part of the experience.</p>
                </div>
                <?php if (!empty($errors)): ?>
                    <div class="register-errors">
                        <?php foreach ($errors as $error): ?>
                            <p><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form class="register-form" action="register.php" method="POST">

                    <div class="register-field">
                        <label for="name">Full name</label>
                        <input type="text" id="name" name="name" placeholder="Your full name"
                            value="<?= htmlspecialchars($old['name'], ENT_QUOTES) ?>" required>
                    </div>

                    <div class="register-field">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com"
                            value="<?= htmlspecialchars($old['email'], ENT_QUOTES) ?>" required>
                    </div>

                    <div class="register-row">
                        <div class="register-field">
                            <label for="birthday">Birthday</label>
                            <input type="date" id="birthday" name="birthday"
                                value="<?= htmlspecialchars($old['birthday'], ENT_QUOTES) ?>">
                        </div>

                        <div class="register-field">
                            <label for="user_type">Customer type</label>
                            <select id="user_type" name="user_type" required>
                                <option value="" disabled <?= $old['user_type'] === '' ? 'selected' : '' ?>>Select type
                                </option>
                                <option value="youth" <?= $old['user_type'] === 'youth' ? 'selected' : '' ?>>Youth
                                </option>
                                <option value="student" <?= $old['user_type'] === 'student' ? 'selected' : '' ?>>Student
                                </option>
                                <option value="adult" <?= $old['user_type'] === 'adult' ? 'selected' : '' ?>>Adult
                                </option>
                                <option value="senior" <?= $old['user_type'] === 'senior' ? 'selected' : '' ?>>Senior
                                </option>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect, ENT_QUOTES) ?>">
                    <div class="register-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Create a password" required>
                    </div>

                    <div class="register-field">
                        <label for="confirm_password">Confirm password</label>
                        <input type="password" id="confirm_password" name="confirm_password"
                            placeholder="Repeat your password" required>
                    </div>

                    <button type="submit" class="register-submit">
                        Create account &rarr;
                    </button>

                </form>

                <div class="register-footer">
                    <p>Already have an account?
                        <a href="login.php?redirect=<?= urlencode($redirect) ?>">Log in</a>
                    </p>
                </div>

            </div>
        </div>
    </main>
</body>

</html>