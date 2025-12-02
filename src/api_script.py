# To run the Predictive Analysis on Vote turnout the api_script.py must be executed.
from flask import Flask, request, jsonify

app = Flask(__name__)

@app.route('/predict', methods=['POST'])
def predict():
    data = request.get_json()

    if 'observations' not in data:
        return jsonify({'error': 'Missing observations'}), 400

    obs_list = data['observations']
    predictions = []

    for obs in obs_list:
        # Here prediction logic has to be replace with the ML model later.
        # Notably, now calculation of a vote turnout percentage based on some fields in the observation will be process.
        try:
            registered_voters = float(obs.get('registered_voters', 0))
            prev_turnout = float(obs.get('prev_turnout', 0))
            literacy_rate = float(obs.get('literacy_rate', 0))

            # Execution of prediction formula for vote turnout percentage.
            predicted_turnout_pct = min(100, prev_turnout * 0.5 + literacy_rate * 0.5)

            predictions.append({'predicted_turnout_pct': predicted_turnout_pct})
        except Exception as e:
            predictions.append({'error': str(e)})

    return jsonify({'predictions': predictions})

if __name__ == '__main__':
    # Execution of api through Run Flask server on localhost:5000.
    app.run(host='127.0.0.1', port=5000)
