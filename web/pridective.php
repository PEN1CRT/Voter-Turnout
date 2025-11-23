  <script>

  // State Data Dictionary
  const stateData = {
    "Lagos": {
      prev2015: 45.3,
      prev2019: 48.7,
      registered: 6700000,
      votes_cast: 3800000,
      literacy: 92.0,
      unemployment: 7.2,
      income: 3000,
      urban: 95,
      security: 0.55,
      competitiveness: 12.5
    },
    "Kano": {
      prev2015: 42.1,
      prev2019: 44.9,
      registered: 5000000,
      votes_cast: 2900000,
      literacy: 55.0,
      unemployment: 9.4,
      income: 1800,
      urban: 65,
      security: 0.40,
      competitiveness: 9.8
    },
    "Enugu": {
      prev2015: 50.2,
      prev2019: 52.0,
      registered: 2100000,
      votes_cast: 1200000,
      literacy: 89.0,
      unemployment: 6.5,
      income: 2200,
      urban: 80,
      security: 0.60,
      competitiveness: 11.3
    }
  };

  // Auto-Fill Function
  function fillStateData() {
    const selected = document.querySelector("select[name='state']").value;
    const data = stateData[selected];
    document.querySelector("input[name='prev_turnout_2015']").value = data.prev2015;
    document.querySelector("input[name='prev_turnout_2019']").value = data.prev2019;
    document.querySelector("input[name='registered_voters']").value = data.registered;
    document.querySelector("input[name='votes_cast']").value = data.votes_cast;
    document.querySelector("input[name='literacy_rate']").value = data.literacy;
    document.querySelector("input[name='unemployment_rate']").value = data.unemployment;
    document.querySelector("input[name='median_income']").value = data.income;
    document.querySelector("input[name='urban_pct']").value = data.urban;
    document.querySelector("input[name='security_index']").value = data.security;
    document.querySelector("input[name='party_competitiveness']").value = data.competitiveness;
  }

  // Auto-fill dataset by default
  window.onload = fillStateData;
</script>
  <div class="input-wrapper">
      <form action="./visualization.php" method="post" enctype="multipart/form-data">
      <table cellpadding="0" cellspacing="0" width="100%" style="border: 0 solid transparent;">
      <thead>
         <tr>
          <th  colspan="2" class="tbheader-title">Predict Voter Turnout</th>
         </tr>
      </thead>
      <tbody id="tbbodycontent">
          <tr>
            <td width="200px">
                <label for="full_name" class="form-label">Select State:</label>
            </td>
            <td>
                <select style="width:100%; padding:12px; margin-top:8px !important;" name="state" onchange="fillStateData()">
                    <option value="">Choose</option>
                    <option value="Lagos">Lagos</option>
                    <option value="Kano">Kano</option>
                    <option value="Enugu">Enugu</option>
                </select>
            </td>
          </tr>
          <tr>
            <td colspan="2" style="font-weight:bold; padding:12px;">
               <h3>Historical Data (2015 & 2019)</h3>
            </td>
          </tr>
          <tr>
            <td>
                <label for="full_name" class="form-label">Prev Turnout 2015 (%):</label>
            </td>
            <td>
                <input required class="form-control" type="text" name="prev_turnout_2015" />
            </td>
          </tr>
          <tr>
            <td>
                <label for="full_name" class="form-label">Prev Turnout 2019 (%):</label>
            </td>
            <td>
                <input required class="form-control" type="text" name="prev_turnout_2019" />
            </td>
          </tr>
        <tr>
            <td colspan="2" style="font-weight:bold; padding:12px;">
                <h3 >Input Variables for 2023 Prediction</h3> 
               <input 
                    required 
                    class="form-control" 
                    type="number" 
                    name="votes_cast" 
                    style="height:0px !important; width:0px !important; visibility:hidden;" 
                />
            </td>
        </tr>
          <tr>
            <td>
               <label for="full_name" class="form-label">Registered Voters:</label>
            </td>
            <td>
                <input required class="form-control" type="number" name="registered_voters" />
            </td>
          </tr>
          <tr>
            <td>
               <label for="full_name" class="form-label">Literacy Rate (%):</label>
            </td>
            <td>
               <input required class="form-control" type="text" name="literacy_rate" />
            </td>
          </tr>
          <tr>
            <td>
                <label for="full_name" class="form-label">Unemployment Rate (%):</label>
            </td>
            <td>
                <input required class="form-control" type="text" name="unemployment_rate" />
            </td>
          </tr>
          <tr>
           <td>
               <label for="full_name" class="form-label">Median Income:</label>
           </td>
           <td>
               <input required class="form-control" type="text" name="median_income" />
           </td>
          </tr>
          <tr>
            <td>
                <label for="full_name" class="form-label">Urban %:</label>
            </td>
            <td>
                <input required class="form-control" type="text" name="urban_pct" />
            </td>
          </tr>
          <tr>
             <td>
                <label for="full_name" class="form-label">Security Index:</label>
             </td>
             <td>
                <input required class="form-control" type="text" name="security_index" />
             </td>
          </tr>
          <tr>
              <td>
                 <label for="full_name" class="form-label">Party Competitiveness:</label>
              </td>
              <td>
                 <input required class="form-control" type="text" name="party_competitiveness" />
              </td>
          </tr>
          <tr style="font-weight:bold; padding:12px;">
             <td style="text-align:right; padding-right:5px;">
                 <input class="nav-link active" type="submit" style="width:210px; margin-top:8px !important;" value="Predict Voters Turnout" />
             </td>
             <td>
                 <input class="nav-link active" type="reset" style="width:120px;" value="Cancel" />
             </td>
          </tr>
        </table>
      </form>
  </div>