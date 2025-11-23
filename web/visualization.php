<?php
include_once './db_connnection.php'; // make sure $conn is defined
include_once './pdamltablesfiles.php';

// Read votes_cast
$votes_cast = isset($_POST['votes_cast']) ? intval($_POST['votes_cast']) : 0;

// Historical turnout data for 2015 and 2019
$historical_turnout = array(
    "Lagos" => array("2015" => 45.3, "2019" => 48.7),
    "Kano"  => array("2015" => 42.1, "2019" => 44.9),
    "Enugu" => array("2015" => 50.2, "2019" => 52.0)
);

//Historical election data
$historical_data = array(
    "Lagos" => array(
        "2015" => array("registered" => 5800000, "votes_cast" => 2600000, "turnout" => 45.3),
        "2019" => array("registered" => 6300000, "votes_cast" => 3070000, "turnout" => 48.7)
    ),
    "Kano" => array(
        "2015" => array("registered" => 4900000, "votes_cast" => 2060000, "turnout" => 42.1),
        "2019" => array("registered" => 5200000, "votes_cast" => 2330000, "turnout" => 44.9)
    ),
    "Enugu" => array(
        "2015" => array("registered" => 1700000, "votes_cast" => 855000, "turnout" => 50.2),
        "2019" => array("registered" => 1800000, "votes_cast" => 936000, "turnout" => 52.0)
    )
);

// check state
if (!isset($_POST['state']) || !is_string($_POST['state'])) {
    header('Location: index.php');
    exit;
}
$state = trim($_POST['state']);
if (!isset($historical_turnout[$state])) {
    die("<h2>Error: Unknown state selected.</h2><p><a href='index.php'>Back</a></p>");
}


// FIX: Add votes_cast to required fields
$required = array(
    'registered_voters',
    'literacy_rate',
    'unemployment_rate',
    'median_income',
    'urban_pct',
    'security_index',
    'party_competitiveness',
    'votes_cast'   // <--- FIX ADDED
);

// validate required fields
$obs = array('state' => $state);
foreach ($required as $field) {
    if (!isset($_POST[$field]) || $_POST[$field] === '') {
        die("<h2>Error: Missing required field: $field</h2><p><a href='index.php'>Back</a></p>");
    }
    $obs[$field] = is_numeric($_POST[$field]) ? floatval($_POST[$field]) : $_POST[$field];
}

// --- call Python API ---
$api_url = "http://127.0.0.1:5000/predict";
$payload = json_encode(array('observations' => array($obs)));

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($payload)
));

$response = curl_exec($ch);
if ($response === false) {
    $err = curl_error($ch);
    curl_close($ch);
    die("<h2>Prediction failed: cURL error</h2><pre>" . htmlspecialchars($err) . "</pre><p><a href='index.php'>Back</a></p>");
}
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpcode != 200) {
    die("<h2>Prediction failed (HTTP $httpcode)</h2><pre>" . htmlspecialchars($response) . "</pre><p><a href='index.php'>Back</a></p>");
}

$data = json_decode($response, true);
if ($data === null) {
    die("<h2>Prediction failed: Invalid JSON response</h2><pre>" . htmlspecialchars($response) . "</pre><p><a href='index.php'>Back</a></p>");
}
if (!isset($data['predictions'][0]['predicted_turnout_pct'])) {
    die("<h2>Prediction failed: Missing predicted value</h2><pre>" . htmlspecialchars($response) . "</pre><p><a href='index.php'>Back</a></p>");
}

$pred_2023 = round($data['predictions'][0]['predicted_turnout_pct'], 2);

// Build turnout_data BEFORE using it
$turnout_data = array(
    "2015" => floatval($historical_turnout[$state]['2015']),
    "2019" => floatval($historical_turnout[$state]['2019']),
    "2023" => floatval($pred_2023)
);

// Votes cast for 2023 (safe integer)
$votes_cast_2023 = isset($obs['votes_cast']) ? intval($obs['votes_cast']) : 0;

// generate a random area_name (if you want human name replace this)
function randomAlphaNum($length = 8) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $pdamlresult = '';
    for ($i = 0; $i < $length; $i++) {
        $pdamlresult .= $characters[mt_rand(0, strlen($characters) - 1)];
    }
    return $pdamlresult;
}
$area_name = randomAlphaNum();
$useremail = isset($_SESSION['useremail']) ? $_SESSION['useremail'] : ''; 
$username = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : '';
$day_register = date("l, F j, Y");
$time_register = date("h:i:sa");
$description = "A voter turnout prediction on " . $day_register . " at " . $time_register . ".";

// Prepare the SQL with placeholders
$stmt = $conn->prepare("INSERT INTO predictvoterturnout (
    area_name,
    pridect_state,
    useremail,
    description,
    prev_turnout_2015,
    prev_turnout_2019,
    prev_turnout_2023,
    registered_voters,
    votes_cast,
    literacy_rate,
    unemployment_rate,
    median_income,
    urban,
    security_index,
    party_competitiveness
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

if(!$stmt){
    die("Prepare failed: " . $conn->error);
}

// Bind the parameters (s=string, d=float, i=int)
$stmt->bind_param(
    "ssssdddiidddddd",
    $area_name,
    $state,
    $useremail,
    $description,
    $turnout_data['2015'],
    $turnout_data['2019'],
    $turnout_data['2023'],
    $obs['registered_voters'],
    $votes_cast_2023,
    $obs['literacy_rate'],
    $obs['unemployment_rate'],
    $obs['median_income'],
    $obs['urban_pct'],
    $obs['security_index'],
    $obs['party_competitiveness']
);

// Execute the statement
if($stmt->execute()){
    echo "Prediction saved successfully!";
} else {
    die("Insert failed: " . $stmt->error);
}

$stmt->close();


$explanation = "This prediction for {$state} is based on state-level factors such as literacy rate, unemployment rate, voter registration numbers, urban population share, past turnout patterns, and the level of security and political competitiveness. The algorithm analyzes how these variables historically influence turnout and uses that relationship to estimate the expected voter participation percentage.";
$turnoutanalysis = "The predicted turnout of {$pred_2023}% for {$state} in 2023 indicates a moderate increase compared to previous years. Factors such as improved literacy rates and urbanization may contribute positively to voter engagement. However, challenges like unemployment and security concerns could temper enthusiasm. Overall, the prediction suggests a cautiously optimistic outlook for voter participation in the upcoming election. Through an understanding on the following:";
$colors = array('rgba(54, 162, 235, 0.8)', 'rgba(255, 206, 86, 0.8)', 'rgba(75, 192, 192, 0.9)');

?>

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
    <table cellpadding="0" cellspacing="0" width="100%" style="border: 0 solid transparent;">
        <thead>
            <tr>
                <th colspan="2" class="tbheader-title">
                    Voter Turnout Prediction - <?php echo htmlspecialchars($state); ?> (2015, 2019, 2023)
                </th>
            </tr>
        </thead>

        <tbody id="tbbodycontent">

            <tr>
                <td colspan="2">
                    <strong style="font-weight:bold; padding:12px; color:blue;">Turnout</strong> 
                    <table width="100%" style="border:0">
                    <tr>
                        <th>Year</th><th>Registered Voters</th><th>Votes Cast</th><th>Turnout (%)</th>
                    </tr>
                    <tr>
                        <td>2015</td>
                        <td><?php echo $historical_data[$state]['2015']['registered']; ?></td>
                        <td><?php echo $historical_data[$state]['2015']['votes_cast']; ?></td>
                        <td><?php echo $turnout_data['2015']; ?>%</td>
                    </tr>
                    <tr>
                        <td>2019</td>
                        <td><?php echo $historical_data[$state]['2019']['registered']; ?></td>
                        <td><?php echo $historical_data[$state]['2019']['votes_cast']; ?></td>
                        <td><?php echo $turnout_data['2019']; ?>%</td>
                    </tr>
                    <tr>
                        <td>2023</td>
                        <td><?php echo $obs['registered_voters']; ?></td>
                        <td><?php echo $obs['votes_cast']; ?></td> <!-- FIXED -->
                        <td><?php echo $turnout_data['2023']; ?>%</td>
                    </tr>
                 </table>   
                </td>
            </tr>

            <tr>
                <td colspan="2" style="font-weight:bold; padding:12px; color:blue;">
                    Explanation
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:justify;">
                    <p><?php echo nl2br(htmlspecialchars($explanation)); ?></p>
                </td>
            </tr>

            <tr>
                <td colspan="2" style="font-weight:bold; padding:12px; color:blue;">
                    Visualization
                </td>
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

                        const ctx = document.getElementById('turnoutChart').getContext('2d');

                        const turnoutChart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Voter Turnout (%)',
                                    data: dataValues,
                                    backgroundColor: barColors,
                                    borderColor: 'rgba(0,0,0,0.15)',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    datalabels: {
                                        anchor: 'end',
                                        align: 'end',
                                        offset: -6,
                                        color: '#000',
                                        font: { weight: 'bold', size: 12 },
                                        formatter: value => value + "%"
                                    },
                                    legend: { display: false }
                                },
                                scales: {
                                    x: { grid: { display: false } },
                                    y: {
                                        beginAtZero: true,
                                        max: 100,
                                        ticks: { stepSize: 10 },
                                        title: { display: true, text: 'Turnout (%)' }
                                    }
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
                    iv.  Other socioeconomic factors (income, unemployment, urbanization) modulate these effects.<br /></p>
                </td>
            </tr>
            <tr style="font-weight:bold; padding:12px;">
                <td colspan="2" style="text-align:right; padding-right:5px;">
                    <a class="nav-link active" style="width:210px; margin-top:8px !important;" href="./dashboard.php">Back</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>
