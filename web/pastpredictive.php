<?php 
include_once './db_connnection.php'; // Make sure $conn is defined

// Fetch all records from 'predictvoterturnout'
$useremail = isset($_SESSION['useremail']) ? $_SESSION['useremail'] : ''; 
$sql = "SELECT area_id, description, pridect_state, prev_turnout_2015, 
        prev_turnout_2019, prev_turnout_2023 
        FROM predictvoterturnout 
        WHERE useremail = '" . $conn->real_escape_string($useremail) . "'";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<style>
#tbview:hover {
    color: blue !important;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
}
</style>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<style>
  .chart-container {
    width: 90%;
    max-width: 600px;
    margin: 12px auto;
    height: 360px;
  }
  .visualbody { font-family: Arial, sans-serif; padding: 10px; }
  h1 { font-size: 20px; margin-bottom: 6px; }
</style>

<div class="visualbody">
    <table cellpadding="0" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th colspan="6" class="tbheader-title">
                    Voter Turnout Prediction
                </th>
            </tr>
        </thead>

        <tbody id="tbbodycontent">

            <tr>
                <td colspan="6" style='border:1px solid blue;'>
                    <strong style="font-weight:bold; padding:12px; color:blue;">Turnout</strong> 
                    <table width="100%" border="1" cellpadding="0" cellspacing="0" style="border:1px solid blue !important;">

                        <tr>
                            <th style="border:1px solid blue;">S/N</th>
                            <th style="border:1px solid blue;">Description</th>
                            <th style="border:1px solid blue;">State</th>
                            <th style="border:1px solid blue;">Turnout (%) 2015</th>
                            <th style="border:1px solid blue;">Turnout (%) 2019</th>
                            <th style="border:1px solid blue;">Turnout (%) 2023</th>
                        </tr>
                        <?php
                        if ($result->num_rows > 0) {
                            $sn = 1;
                            while ($row = $result->fetch_assoc()) {
                                $url = "./viewpreviousvoterturnout.php?id=" . $row['area_id'];
                                echo "<tr id ='tbview' onclick=\"window.location='$url'\">
                                    <td style='border:1px solid blue;'>" . $sn++ . "</td>
                                    <td style='border:1px solid blue;'>" . htmlspecialchars($row['description']) . "</td>
                                    <td style='border:1px solid blue;'>" . htmlspecialchars($row['pridect_state']) . "</td>
                                    <td style='border:1px solid blue;'>" . htmlspecialchars($row['prev_turnout_2015']) . "%</td>
                                    <td style='border:1px solid blue;'>" . htmlspecialchars($row['prev_turnout_2019']) . "%</td>
                                    <td style='border:1px solid blue;'>" . (isset($row['prev_turnout_2023']) ? htmlspecialchars($row['prev_turnout_2023']) : '-') . "%</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;'>No data found</td></tr>";
                        }
                        ?>
                    </table>   
                </td>
            </tr>
            <tr style="font-weight:bold; padding:12px;">
                <td colspan="6" style="text-align:right; padding-right:5px;">
                    <a class="nav-link active" style="width:210px; margin-top:8px !important;" href="./dashboard.php">Back now</a>
                </td>
            </tr>

        </tbody>
    </table>
</div>
