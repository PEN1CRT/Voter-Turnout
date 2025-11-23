<?php
include_once "./db_connnection.php";

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$area_id = intval($_GET['id']);

$sql = "SELECT * FROM predictvoterturnout WHERE area_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $area_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Record not found.");
}




//  FIX 1: Define missing variables from the database

$state = $data['pridect_state'];   // state name

// Historical turnout percentages
$historical_turnout = [
    "2015" => floatval($data['prev_turnout_2015']),
    "2019" => floatval($data['prev_turnout_2019']),
    "2023" => floatval($data['prev_turnout_2023'])
];

$turnout_data = [
    "2015" => $historical_turnout["2015"],
    "2019" => $historical_turnout["2019"],
    "2023" => $historical_turnout["2023"],
];

$explanation = "
This prediction for {$state} is based on state-level factors such as literacy rate, unemployment rate, voter registration numbers, urban population share, past turnout patterns, and the level of security and political competitiveness.
";
$turnoutanalysis = "The predicted turnout of {$historical_turnout["2023"]}% for {$state} in 2023 indicates a moderate increase compared to previous years. Factors such as improved literacy rates and urbanization may contribute positively to voter engagement. However, challenges like unemployment and security concerns could temper enthusiasm. Overall, the prediction suggests a cautiously optimistic outlook for voter participation in the upcoming election. Through an understanding on the following:";
$colors = ['rgba(54, 162, 235, 0.8)', 'rgba(255, 206, 86, 0.8)', 'rgba(75, 192, 192, 0.9)'];

?>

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
    <table width="100%" style="border:0;">
        <thead>
            <tr>
                <th colspan="2" class="tbheader-title">
                    Voter Turnout Prediction - <?php echo htmlspecialchars($state); ?> (2015, 2019, 2023)
                </th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td colspan="2">
                    <strong style="font-weight:bold; color:blue;">Turnout</strong>

                    <table width="100%">
                        <tr>
                            <th>State</th>
                            <th>Turnout (%) 2015</th>
                            <th>Turnout (%) 2019</th>
                            <th>Turnout (%) 2023</th>
                        </tr>

                        <tr>
                            <td><?php echo htmlspecialchars($state); ?></td>
                            <td><?php echo $turnout_data['2015']; ?>%</td>
                            <td><?php echo $turnout_data['2019']; ?>%</td>
                            <td><?php echo $turnout_data['2023']; ?>%</td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td colspan="2" style="font-weight:bold; color:blue;">Explanation</td>
            </tr>

            <tr>
                <td colspan="2">
                    <p><?php echo nl2br(htmlspecialchars($explanation)); ?></p>
                </td>
            </tr>

            <tr>
                <td colspan="2" style="font-weight:bold; color:blue;">Visualization</td>
            </tr>

            <tr>
                <td colspan="2">
                    <div class="chart-container">
                        <canvas id="turnoutChart"></canvas>
                    </div>

                    <script>
                        const labels = <?php echo json_encode(array_keys($turnout_data)); ?>;
                        const dataValues = <?php echo json_encode(array_values($turnout_data)); ?>;
                        const barColors = <?php echo json_encode($colors); ?>;

                        const ctx = document.getElementById('turnoutChart');

                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Voter Turnout (%)',
                                    data: dataValues,
                                    backgroundColor: barColors
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    datalabels: {
                                        anchor: 'end',
                                        align: 'end',
                                        color: '#000',
                                        font: { weight: 'bold' },
                                        formatter: value => value + "%"
                                    }
                                },
                                scales: {
                                    y: { beginAtZero: true, max: 100 }
                                }
                            },
                            plugins: [ChartDataLabels]
                        });
                    </script>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="font-weight:bold; padding:12px; color:blue;">
                    Turnout Analysis
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:justify;">
                    <p><?php echo nl2br(htmlspecialchars($turnoutanalysis));?>
                    <br />
                    1. <b>Registered voters: </b> A higher number of registered voters doesn&lsquo;t guarantee higher turnout, but regions with more voters may show more variability.<br />
                    2. <b>Votes cast: </b>Directly used to calculate turnout which is more an outcome than a factor, but historic votes cast can reflect engagement patterns.<br />
                    3. <b>Literacy rate: </b>Higher literacy usually correlates with higher voter participation. People who can read and understand civic materials are more likely to vote.<br />
                    4. <b>Unemployment rate: </b>Can affect turnout negatively; higher unemployment may reduce participation due to disillusionment or lack of resources.<br />
                    5. <b>Median income: </b>Areas with higher income often have higher turnout; low-income populations may face barriers like transportation, time, or lack of awareness.<br />
                    6. <b>Urban: </b>Urbanization matters: urban areas often have better access to polling stations, campaigns, and voter information, increasing turnout.<br />
                    7. <b>Security index: </b>Low security (conflict, violence, unrest) discourages voting. High security encourages participation.<br />
                    8. <b>Party competitiveness: </b>Elections that are more competitive tend to increase voter turnout. If a race is seen as a foregone conclusion, turnout drops.<br /><br />
                    Note!: <b>Historical turnout: </b>Past behaviour is a strong predictor, where an areas with consistently high turnout are likely to remain high unless major events intervene.<br /><br />
                    <b>Summary:</b> Key factors that most influence voter turnout predictions:<br />
                    i.   Literacy rate affects civic awareness.<br />
                    ii.  Security index affects willingness/ability to vote.<br />
                    iii. Party competitiveness / past turnout motivates voters to participate.<br />
                    iv.  Other socioeconomic factors (income, unemployment, urbanization) modulate these effects.<br /><br /></p>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:right;">
                    <a href="./pastpredictive.php" class="nav-link active" style="width:210px;">Back</a>
                </td>
            </tr>

        </tbody>
    </table>
</div>