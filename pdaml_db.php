<?php
include_once './db_connnection.php'; // make sure $conn is defined
include_once './pdamltablesfiles.php';

if (!isset($_REQUEST['action'])) {
    echo '<script>window.location="index.php";</script>';
    exit;
}

switch ($_REQUEST['action']) {

    case "NEW_PDAML":
    if (!empty($_POST['full_name']) &&
        !empty($_POST['user_name']) &&
        !empty($_POST['user_email']) &&
        !empty($_POST['user_password']) &&
        !empty($_POST['user_confirm'])
    ) {
        $conn = new mysqli("127.0.0.1", "root", "", "pdamldatabase", 3307);
        $conn->set_charset("utf8mb4");
        $sql = "CREATE TABLE IF NOT EXISTS pdmlaccess (
            pin_id INT AUTO_INCREMENT PRIMARY KEY,
            userbmiskey VARCHAR(50) NOT NULL,
            userfullname VARCHAR(90) NOT NULL,
            username VARCHAR(90) NOT NULL,
            userpassword VARCHAR(255) NOT NULL,
            useremail VARCHAR(50) NOT NULL,
            userdate VARCHAR(50) NOT NULL,
            userprofilepic VARCHAR(50) NOT NULL DEFAULT '',
            accesslevel VARCHAR(50) NOT NULL DEFAULT 'User',
            statuslog VARCHAR(50) NOT NULL DEFAULT 'Active'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        $conn->query($sql); // ❗ If this fails, script STOPS

        // Password match check
        if ($_POST['user_password'] !== $_POST['user_confirm']) {
            echo '<script>window.location="createaccount.php?pass_error=The passwords do not match.";</script>';
            exit;
        }
        // Email validation
        $email = $_POST['user_email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo '<script>window.location="createaccount.php?pass_error=Invalid email format.";</script>';
            exit;
        }
        // Check if email already exists
        $stmt = $conn->prepare("SELECT pin_id FROM pdmlaccess WHERE useremail = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo '<script>window.location="createaccount.php?pass_error=The email already exists.";</script>';
            exit;
        }
        $stmt->close();

        // Generate random key
        function randomAlphaNum($length = 8) {
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            return substr(str_shuffle($characters), 0, $length);
        }

        $userbmiskey  = randomAlphaNum();
        $username     = $_POST['user_name'];
        $fullname     = $_POST['full_name'];
        $day_register = date("l, F j, Y");
        $passwordHash = password_hash($_POST['user_password'], PASSWORD_DEFAULT);

        // Insert user
        $stmt3 = $conn->prepare("
            INSERT INTO pdmlaccess 
            (userbmiskey, userfullname, username, userpassword, useremail, userdate, userprofilepic, accesslevel, statuslog) 
            VALUES (?, ?, ?, ?, ?, ?, '', 'User', 'Active')
        ");

        if (!$stmt3) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt3->bind_param(
            "ssssss",
            $userbmiskey,
            $fullname,
            $username,
            $passwordHash,
            $email,
            $day_register
        );

        if ($stmt3->execute()) {
            session_start();
            $_SESSION['user_id']    = $stmt3->insert_id;
            $_SESSION['username']  = $username;
            $_SESSION['useremail'] = $email;
            $_SESSION['fullname']  = $fullname;

            echo '<script>window.location="dashboard.php?reg_information=Account created successfully.";</script>';
        } else {
            echo "Insert Error: " . $stmt3->error;
        }

        $stmt3->close();

    } else {
        echo '<script>window.location="createaccount.php?pass_error=Please fill in all required fields.";</script>';
    }
    break;

    case "LOGIN":
    if (!empty($_POST['user_name']) && !empty($_POST['user_password'])) {

        $user = $_POST['user_name'];
        $pass = $_POST['user_password'];

        $stmt = $conn->prepare("SELECT * FROM pdmlaccess WHERE username = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!$row || !password_verify($pass, $row['userpassword'])) {
            echo '<script>window.location="./newpredictive.php?pass_error=Invalid username or password.";</script>';
            exit;
        }

        session_start();
        $_SESSION['user_id'] = $row['pin_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['useremail'] = $row['useremail'];
        $_SESSION['fullname'] = $row['userfullname'];

        echo '<script>window.location="./dashboard.php?reg_information=Login successful!";</script>';
    }
    break;

    case "FORGOTTENPASS":
        if (!empty($_POST['user_email'])) {
            $email = $_POST['user_email'];
            $stmt = $conn->prepare("SELECT * FROM pdmlaccess WHERE useremail = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                // Send email using PHPMailer (keep your existing PHPMailer code here)
            } else {
                echo '<script>window.location="forgottenpassword.php?pass_error=Email not found. Please try again.";</script>';
            }
        } else {
            echo '<script>window.location="forgottenpassword.php?pass_error=The field marked with * is mandatory.";</script>';
        }
        break;
    case "LOGOUT":
        session_start();
        session_unset();
        session_destroy();
        echo '<script>window.location="./newpredictive.php"; </script>';
        exit; 
    break;
    default:
        echo '<script>window.location="index.php";</script>';
        break;
}
?>
