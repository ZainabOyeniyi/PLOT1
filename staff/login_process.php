<?php
if (isset($_POST['username']) && isset($_POST['password'])) {
    include "../includes/db.php";
    function validate_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $username = validate_input($_POST['username']);
    $password = validate_input($_POST['password']);

    if (empty($username)) {
        $em = "User name is required";
        header("Location: ../staff/login.php?error=$em");
        exit();
    } else if (empty($password)) {
        $em = "Password is required";
        header("Location: ../staff/login.php?error=$em");
        exit();
    }

    $sql = "SELECT * FROM staff WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_name]);

    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch();
        $usernameDB = $user['username'];
        $passwordDB = $user['password'];
        $role = $user['role'];
        $id = $user['id'];

        if ($user_name === $usernameDB) {
            if (password_verify($password, $passwordDB)) {
                if ($role == "admin") {
                    $_SESSION['role'] = $role;
                    $_SESSION['id'] = $id;
                    $_SESSION['username'] = $usernameDB;
                    header("Location: ../dashboard.php");

                } else if ($role == "receptionist") {
                    $_SESSION['role'] = $role;
                    $_SESSION['id'] = $id;
                    $_SESSION['username'] = $usernameDB;
                    header("Location: ../dashboard.php");

                } else if ($role == "manager") {
                    $_SESSION['role'] = $role;
                    $_SESSION['id'] = $id;
                    $_SESSION['username'] = $usernameDB;
                    header("Location: ../dashboard.php");

                } else {
                    $em = "Unknown error occured";
                    header("Location: login.php?error=$em");
                    exit();
                }
            } else {
                $em = "Incorrect username or password";
                header("Location: login.php?error=$em");
                exit();
            }

        } else {
            $em = "Unknown error occured";
            header("Location: login.php?error=$em");
            exit();
        }



    } else {
        $em = "Unknown error occured";
        header("Location: login.php?error=$em");
        exit();
    }
}


?>