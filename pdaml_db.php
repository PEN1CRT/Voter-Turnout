<?php
include_once './db_connnection.php'; // make sure $conn is defined
include_once './pdamltablesfiles.php';

if (!isset($_REQUEST['action'])) {
    echo '<script>window.location="index.php";</script>';
    exit;
}

switch ($_REQUEST['action']) {

    case "NEW_PDAML":
        if (!empty($_POST['full_name']) && !empty($_POST['user_name']) &&
            !empty($_POST['user_email']) && !empty($_POST['user_password']) &&
            !empty($_POST['user_confirm'])) {

            if ($_POST['user_password'] != $_POST['user_confirm']) {
                echo '<script>window.location="createaccount.php?pass_error=The passwords do not match. Please try again.";</script>';
                exit;
            }

            $email = $_POST['user_email'];
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo '<script>window.location="createaccount.php?pass_error=Invalid email format!";</script>';
                exit;
            }

            // Check if email exists
            $stmt = $conn->prepare("SELECT * FROM usersaccess WHERE useremail = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo '<script>window.location="createaccount.php?pass_error=The Email already exists!";</script>';
                exit;
            }

            $username = $_POST['user_name'];
            $password = $_POST['user_password'];

            // Check username + password combination
            $stmt2 = $conn->prepare("SELECT * FROM usersaccess WHERE username = ? AND userpassword = ?");
            $stmt2->bind_param("ss", $username, $password);
            $stmt2->execute();
            $result2 = $stmt2->get_result();

            if ($result2->num_rows > 0) {
                echo '<script>window.location="createaccount.php?pass_error=Your username or password is too weak. Please create a stronger one.";</script>';
                exit;
            }

            // Generate random key
            function randomAlphaNum($length = 8) {
                $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                $pdamlresult = '';
                for ($i = 0; $i < $length; $i++) {
                    $pdamlresult .= $characters[mt_rand(0, strlen($characters) - 1)];
                }
                return $pdamlresult;
            }

            $userbmiskey = randomAlphaNum();
            $day_register = date("l, F j, Y");

            $stmt3 = $conn->prepare("INSERT INTO usersaccess (userbmiskey, userfullname, username, userpassword, useremail, userdate, userprofilepic, statuslog) VALUES (?, ?, ?, ?, ?, ?, '', 'Active')");
            $stmt3->bind_param("ssssss", $userbmiskey, $_POST['full_name'], $username, $password, $email, $day_register);
            if ($stmt3->execute()) {
                session_start();
                $_SESSION['user_id'] = $stmt3->insert_id;
                $_SESSION['username'] = $username;
                $_SESSION['useremail'] = $_POST['user_email'];
                $_SESSION['fullname'] = $_POST['full_name'];
                echo '<script>window.location="dashboard.php?reg_information=The Account creation was successful!";</script>';
            } else {
                echo "Error: " . $stmt3->error;
            }

        } else {
            echo '<script>window.location="createaccount.php?pass_error=Kindly fill in all required fields.";</script>';
        }
        break;

    case "LOGIN":
        if (!empty($_POST['user_name']) && !empty($_POST['user_password'])) {
            $user = $_POST['user_name'];
            $pass = $_POST['user_password'];

            $stmt = $conn->prepare("SELECT * FROM usersaccess WHERE username = ? AND userpassword = ?");
            $stmt->bind_param("ss", $user, $pass);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            if (!$row) {
                echo '<script>window.location="newpridective.php?pass_error=Invalid Password or user name.";</script>';
            } else {
                session_start();
                $_SESSION['user_id'] = $row['pin_id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['useremail'] = $row['useremail'];
                $_SESSION['fullname'] = $row['userfullname'];
                echo '<script>window.location="dashboard.php?reg_information=The account login was successful!";</script>';
            }
        } else {
            echo '<script>window.location="newpridective.php?pass_error=Kindly fill in all required fields.";</script>';
        }
        break;

    case "FORGOTTENPASS":
        if (!empty($_POST['user_email'])) {
            $email = $_POST['user_email'];
            $stmt = $conn->prepare("SELECT * FROM usersaccess WHERE useremail = ?");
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
        echo '<script>window.location="./newpridective.php"; </script>';
        exit; 
    break;
    default:
        echo '<script>window.location="index.php";</script>';
        break;
}
?>
