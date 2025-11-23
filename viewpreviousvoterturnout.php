<?php
    session_start();
    require_once './connectdatabase.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard</title>
        <?php 
			require_once './web/connector.php';
		    require_once './web/layoutenhancement.php'; 
        ?>
    </head>

    <body class="bg-gray-100"> 
    <?php require_once './web/dashboardheader.php';?>
        <section class="slider-hero" id="secdash">
	        <div class="tns-outer" id="tns1-ow">
                <div class="dashboard">

                    <!-- Sidebar -->
                    <?php require_once './web/Sidebar.php'; ?>

                    <!-- Main Content -->
                    <div class="main-content">

                        <!-- Stats or Content Section -->
                        <div class="stats-container">     
                            <div id="manageAdminSection">
                                <div class="overflow-x-auto">
                                    <?php require_once './web/viewpreviousvoterturnout.php'; ?>
                                </div>
                            </div>
                        </div>
                    </div> <!-- End Main Content -->
                </div> <!-- End Dashboard -->
                <?php require_once './web/dashboardfooter.php'; ?>
            </div>
        </section>
        <script src="./js/dashboard.js"></script>
    </body>
</html>
