# src/predict_api.py
import os
import joblib
from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd

MODEL_DIR = "../models"
DEFAULT_MODEL = os.environ.get('MODEL_NAME', 'xgb_model.joblib')

app = Flask(__name__)
CORS(app)  # allow AJAX requests from PHP dev host; tighten in production
MODEL_CACHE = {}

def load_model(name=DEFAULT_MODEL):
    path = os.path.join(MODEL_DIR, name)
    if name in MODEL_CACHE:
        return MODEL_CACHE[name]
    if not os.path.exists(path):
        raise FileNotFoundError(f"Model file not found: {path}")
    model = joblib.load(path)
    MODEL_CACHE[name] = model
    return model

@app.route('/status', methods=['GET'])
def status():
    return jsonify({"status": "ok", "model": DEFAULT_MODEL})

@app.route('/predict', methods=['POST'])
def predict():
    """
    Expects JSON:
    {
      "observations": [ {feature1: val1, feature2: val2, ...}, ... ],
      "model": "xgb_model.joblib"  # optional
    }
    """
    data = request.get_json(force=True)
    if not data:
        return jsonify({"error": "missing JSON body"}), 400
    model_name = data.get('model', DEFAULT_MODEL)
    obs = data.get('observations')
    if obs is None:
        return jsonify({"error": "missing 'observations' key"}), 400

    # ensure obs is list
    if isinstance(obs, dict):
        obs = [obs]

    df = pd.DataFrame(obs)
    model = load_model(model_name)
    # model pipeline expects the full feature set (including 'state')
    try:
        preds = model.predict(df)
    except Exception as e:
        return jsonify({"error": "prediction failed", "message": str(e)}), 500

    df['predicted_turnout_pct'] = preds.tolist()
    return jsonify({"predictions": df.to_dict(orient='records')})

if __name__ == "__main__":
    # for development
    app.run(host='0.0.0.0', port=5000, debug=False)

