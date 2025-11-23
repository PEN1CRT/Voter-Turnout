# src/evaluate.py
import os
import joblib
import json
import pandas as pd
from data_pipeline import load_data, prepare_train_test, get_feature_columns
from utils import evaluate_regression

MODEL_DIR = "../models"
OUT_PATH = os.path.join(MODEL_DIR, "evaluation_results.json")

def evaluate_all(test_year=2023):
    df = load_data()
    X_train, X_test, y_train, y_test, preprocessor = prepare_train_test(df, test_year=test_year)
    feature_cols = get_feature_columns()[0] + get_feature_columns()[1]

    results = {}
    for name in ['ridge', 'rf', 'xgb']:
        model_path = os.path.join(MODEL_DIR, f'{name}_model.joblib')
        if not os.path.exists(model_path):
            print(f"Warning: {model_path} not found. Skipping.")
            continue
        model = joblib.load(model_path)
        y_pred = model.predict(X_test)
        results[name] = evaluate_regression(y_test, y_pred)

        # per-state metrics (uses original test rows)
        test_df = df[df['year'] == test_year].copy()
        test_df['pred'] = y_pred
        per_state = {}
        for s in test_df['state'].unique():
            df_s = test_df[test_df['state'] == s]
            per_state[s] = evaluate_regression(df_s['turnout_pct'], df_s['pred'])
        results[name]['per_state'] = per_state

    with open(OUT_PATH, 'w') as f:
        json.dump(results, f, indent=2)
    print("Saved evaluation to", OUT_PATH)
    return results

if __name__ == "__main__":
    evaluate_all()

