**# voter-turnout-prediction**
Voter Turnout Prediction System is a PHP, MySQL, and Machine Learning powered platform for predicting voter turnout across Nigerian states.   It includes data visualization, historical comparison, and user-based prediction logging.

**🛠️ Technologies Used**

| Component        | Technology                      |
|------------------|---------------------------------|
| Backend          | PHP (XAMPP)                     |
| Database         | MySQL                           |
| Frontend         | HTML, CSS, JavaScript, Chart.js |
| Machine Learning | Python, Scikit-learn            |
| Storage          | MySQL Predictive Records        |
| Version Control  | Git + GitHub                    |

**📁 Folder Structure**

**📁/pasml**
- db_connnection.php # Database connection file
-  pdaml_db.php # Authentication / DB utilities
- dashboard.php # User dashboard
- predictvoterturnout.php # Handles ML prediction + insert record
- viewpreviousvoterturnout.php # View previous records
- deletepredictive.php # Delete prediction record

**📁 web/**
- visualization.php # Chart visualization
- pastpredictive.php # List of previous predictions
- assets/
- css/
- js/
- images/

**📁 src/**
- python_prediction.py # Python ML Prediction script
- model.pkl # Trained ML model
- requirements.txt

**⚙️ Installation Guide**

**1️⃣ Install XAMPP**
Download XAMPP and install:
https://www.apachefriends.org
**Enable:**
- Apache
- MySQL

**2️⃣ Clone or Download the Project**
- bash
- cd C:\xampp\htdocs\pasml
- git init
- git add .
- git commit -m "Initial commit - voter turnout prediction system"
- git clone https://github.com/PEN1CRT/voter-turnout-prediction.git
- git push -u origin main

**🤖 Python ML Model Setup**

**3️⃣ Install dependencies**
- bash
- pip install -r requirements.txt
  - numpy
  - pandas
  - scikit-learn
  - flask
  - joblib
    
**4️⃣ Start the Python API server**
- bash
- cd C:\xampp\htdocs\pasml\src
- py   api_script.py

**5️⃣ Import the Database**
- Open phpMyAdmin
- Create a database:
