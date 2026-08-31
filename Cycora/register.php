<?php

require_once 'config/database.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";


    // =========================================
    // VALIDATION
    // =========================================

    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($confirmPassword)
    ) {

        $message = "Please fill in all fields.";
        $messageType = "error";

    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    }

    elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters.";
        $messageType = "error";

    }

    elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match.";
        $messageType = "error";

    }

    else {

        // =========================================
        // CHECK IF EMAIL EXISTS
        // =========================================

        $check = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->execute([$email]);


        if ($check->fetch()) {

            $message = "An account with that email already exists.";
            $messageType = "error";

        }

        else {

            // =========================================
            // HASH PASSWORD
            // =========================================

            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


            // =========================================
            // INSERT USER
            // =========================================

            $stmt = $pdo->prepare(
                "INSERT INTO users
                (name, email, password)
                VALUES (?, ?, ?)"
            );


            $stmt->execute([
                $name,
                $email,
                $hashedPassword
            ]);


            $message =
                "Account created successfully! You can now log in.";

            $messageType = "success";

        }

    }

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Cycora — Create Account</title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>


<body>


    <main class="auth-page">


        <div class="auth-container">


            <!-- BRAND -->

            <a
                href="index.php"
                class="auth-brand"
            >

                <span class="brand-mark">
                    C
                </span>

                <span>
                    Cycora
                </span>

            </a>


            <!-- FORM CARD -->

            <div class="auth-card">


                <div class="auth-heading">

                    <p class="eyebrow">
                        Get Started
                    </p>

                    <h1>
                        Create your account.
                    </h1>

                    <p>
                        Start building your study cycle.
                    </p>

                </div>


                <?php if (!empty($message)): ?>

                    <div
                        class="auth-message <?= $messageType ?>"
                    >

                        <?= htmlspecialchars($message) ?>

                    </div>

                <?php endif; ?>


                <form
                    method="POST"
                    action=""
                    class="auth-form"
                >


                    <!-- NAME -->

                    <div class="auth-field">

                        <label for="name">
                            Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Your name"
                            value="<?= htmlspecialchars($_POST["name"] ?? "") ?>"
                            required
                        >

                    </div>


                    <!-- EMAIL -->

                    <div class="auth-field">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="you@example.com"
                            value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                            required
                        >

                    </div>


                    <!-- PASSWORD -->

                    <div class="auth-field">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="At least 8 characters"
                            required
                        >

                    </div>


                    <!-- CONFIRM PASSWORD -->

                    <div class="auth-field">

                        <label for="confirm_password">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Enter your password again"
                            required
                        >

                    </div>


                    <button
                        type="submit"
                        class="button primary auth-button"
                    >

                        Create Account

                    </button>


                </form>


                <p class="auth-switch">

                    Already have an account?

                    <a href="login.php">
                        Log in
                    </a>

                </p>


            </div>


        </div>


    </main>


</body>

</html>