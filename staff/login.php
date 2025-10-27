<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Plot1 Suites Staff Login</title>
    <!-- Google Fonts for elegant style -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Playfair+Display&display=swap"
        rel="stylesheet" />
    <style>
        /* Reset & base */
        * {
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #1b2735 0%, #090a0f 100%);
            color: #fff;
        }

        /* Center container */
        .login-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Card */
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.6);
            padding: 40px;
            width: 350px;
            text-align: center;
        }

        /* Logo placeholder */
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 30px;
            color: #f0c040;
            /* Luxurious gold */
            letter-spacing: 2px;
        }

        /* Form styles */
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 600;
            margin-bottom: 8px;
            text-align: left;
            font-size: 14px;
            color: #ddd;
        }

        input[type="text"],
        input[type="password"] {
            padding: 12px 15px;
            margin-bottom: 25px;
            border-radius: 8px;
            border: none;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            transition: background-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            background: rgba(255, 255, 255, 0.2);
            outline: none;
        }

        /* Button */
        button {
            background: #f0c040;
            color: #1b2735;
            font-weight: 700;
            padding: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background: #d4a20d;
        }

        /* Forgot password or extra links */
        .extra-links {
            margin-top: 15px;
            font-size: 13px;
            color: #bbb;
        }

        .extra-links a {
            color: #f0c040;
            text-decoration: none;
            font-weight: 600;
        }

        .extra-links a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 400px) {
            .login-card {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card" role="main">
            <div class="logo">Plot1 Suites</div>
            <form action="login_process.php" method="POST">
                <?php
                if (isset($_GET['error'])) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo stripcslashes($_GET['error']); ?>
                    </div>
                <?php } ?>

                <?php
                if (isset($_GET['success'])) { ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo stripcslashes($_GET['success']); ?>
                    </div>
                <?php } ?>
                <?php
                $pass = 123;
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                echo $hash;
                ?>
                <label for="username">Username</label>
                <input id="username" name="username" type="text" placeholder="Enter your username" required autofocus />
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Enter your password" required />

                <button type="submit">Login</button>
            </form>
            <div class="extra-links">
                <a href="#">Forgot Password?</a>
            </div>
        </div>
    </div>
</body>

</html>