<?php

require_once __DIR__ . '/../app/bootstrap.php';

$loginData = $loginController->index();

extract($loginData);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BSCinema</title>
    <link rel="stylesheet" href="../assets/css/login.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>
    <main class="login-page">

        <div class="login-container">

            <div class="login-card">

                <div class="login-heading">
                    <span class="login-eyebrow">WELCOME BACK</span>
                    <h1>Good to see you.</h1>
                    <p>Log in to continue your cinema experience.</p>
                </div>
                <?php if (!empty($errors)): ?>
                <div class="login-errors">
                    <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <form method="POST" action="login.php" class="login-form">

                    <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect, ENT_QUOTES) ?>">

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password"
                            autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="login-submit">
                        Log in <span>&rarr;</span>
                    </button>

                </form>

                <div class="login-footer">
                    <p>Don't have an account yet?</p>
                    <a href="register.php">Create an account</a>
                </div>

            </div>

            <div class="login-decoration">
                <h2>Your next movie night <span>starts here.</span></h2>
                <p>Keep track of your bookings, bring your friends together and make your next cinema experience count.
                </p>
            </div>

        </div>

    </main>

</body>

</html>