<?php

session_start();

require_once 'config/database.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";


    // =========================================
    // VALIDATION
    // =========================================

    if (
        empty($email) ||
        empty($password)
    ) {

        $message = "Please enter your email and password.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } else {

        // =========================================
        // FIND USER
        // =========================================

        $stmt = $pdo->prepare(
            "SELECT id, name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch();


        // =========================================
        // CHECK PASSWORD
        // =========================================

        if (
            $user &&
            password_verify(
                $password,
                $user["password"]
            )
        ) {

            // =====================================
            // LOGIN SUCCESS
            // =====================================

            session_regenerate_id(true);


            $_SESSION["user_id"] =
                $user["id"];

            $_SESSION["user_name"] =
                $user["name"];

            $_SESSION["user_email"] =
                $user["email"];


            // Redirect to dashboard

            header(
                "Location: index.php"
            );

            exit;


        } else {

            // Don't reveal whether the email
            // or password was incorrect.

            $message =
                "Invalid email or password.";

            $messageType = "error";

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

    <title>Cycora — Log In</title>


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


            <!-- LOGIN CARD -->

            <div class="auth-card">


                <div class="auth-heading">

                    <p class="eyebrow">
                        Welcome Back
                    </p>


                    <h1>
                        Let's focus.
                    </h1>


                    <p>
                        Log in to continue your study cycle.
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
                            placeholder="Your password"
                            required
                        >

                    </div>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        class="button primary auth-button"
                    >

                        Log In

                    </button>


                </form>


                <p class="auth-switch">

                    Don't have an account?

                    <a href="register.php">
                        Create one
                    </a>

                </p>


            </div>


        </div>


    </main>


</body>

</html>
