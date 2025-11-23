# your_api_script.py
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
        # Example prediction logic (replace with your ML model later)
        # For now, we just calculate a fake turnout percentage based on some fields
        try:
            registered_voters = float(obs.get('registered_voters', 0))
            prev_turnout = float(obs.get('prev_turnout', 0))
            literacy_rate = float(obs.get('literacy_rate', 0))

            # Fake prediction formula
            predicted_turnout_pct = min(100, prev_turnout * 0.5 + literacy_rate * 0.5)

            predictions.append({'predicted_turnout_pct': predicted_turnout_pct})
        except Exception as e:
            predictions.append({'error': str(e)})

    return jsonify({'predictions': predictions})

if __name__ == '__main__':
    # Run Flask server
    app.run(host='127.0.0.1', port=5000)
