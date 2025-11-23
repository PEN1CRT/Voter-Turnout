<?php
require_once '../connectdatabase.php';
 session_start();

            if (!isset($_GET['id'])) {
                die("Invalid request.");
            }

            $area_id = intval($_GET['id']);
            $useremail = $_SESSION['useremail'];

            // SECURE DELETE only for the logged-in user's record
            $sql = "DELETE FROM predictvoterturnout WHERE area_id = ? AND useremail = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("is", $area_id, $useremail);

            if ($stmt->execute()) {
                echo "<script>alert('Record deleted successfully.'); window.location='../deletepredictive.php';</script>";
            } else {
                echo "Error deleting record: " . $conn->error;
            }
?>