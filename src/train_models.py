# src/train_models.py
import os
import joblib
import json
from sklearn.linear_model import Ridge
from sklearn.ensemble import RandomForestRegressor
import xgboost as xgb
from sklearn.model_selection import GridSearchCV
from sklearn.pipeline import Pipeline

from data_pipeline import load_data, prepare_train_test

MODEL_DIR = "../models"
os.makedirs(MODEL_DIR, exist_ok=True)

def train_all(test_year=2023):
    df = load_data()
    X_train, X_test, y_train, y_test, preprocessor = prepare_train_test(df, test_year=test_year)

    results = {}

    # 1) Ridge (regularized linear) baseline
    pipe_ridge = Pipeline([('preproc', preprocessor), ('clf', Ridge(random_state=42))])
    params_ridge = {'clf__alpha': [0.1, 1.0, 10.0]}
    gs_ridge = GridSearchCV(pipe_ridge, params_ridge, cv=3, scoring='neg_mean_absolute_error', n_jobs=-1)
    gs_ridge.fit(X_train, y_train)
    best_ridge = gs_ridge.best_estimator_
    joblib.dump(best_ridge, os.path.join(MODEL_DIR, 'ridge_model.joblib'))
    results['ridge'] = {'best_params': gs_ridge.best_params_}

    # 2) Random Forest
    pipe_rf = Pipeline([('preproc', preprocessor), ('clf', RandomForestRegressor(random_state=42, n_jobs=-1))])
    params_rf = {
        'clf__n_estimators': [100, 300],
        'clf__max_depth': [10, 20, None]
    }
    gs_rf = GridSearchCV(pipe_rf, params_rf, cv=3, scoring='neg_mean_absolute_error', n_jobs=-1)
    gs_rf.fit(X_train, y_train)
    best_rf = gs_rf.best_estimator_
    joblib.dump(best_rf, os.path.join(MODEL_DIR, 'rf_model.joblib'))
    results['rf'] = {'best_params': gs_rf.best_params_}

    # 3) XGBoost (Gradient Boosting)
    pipe_xgb = Pipeline([('preproc', preprocessor),
                         ('clf', xgb.XGBRegressor(objective='reg:squarederror', random_state=42, n_jobs=4))])
    params_xgb = {
        'clf__n_estimators': [100, 300],
        'clf__learning_rate': [0.05, 0.1],
        'clf__max_depth': [3, 6]
    }
    gs_xgb = GridSearchCV(pipe_xgb, params_xgb, cv=3, scoring='neg_mean_absolute_error', n_jobs=-1)
    gs_xgb.fit(X_train, y_train)
    best_xgb = gs_xgb.best_estimator_
    joblib.dump(best_xgb, os.path.join(MODEL_DIR, 'xgb_model.joblib'))
    results['xgb'] = {'best_params': gs_xgb.best_params_}

    # Save summary
    with open(os.path.join(MODEL_DIR, 'training_summary.json'), 'w') as f:
        json.dump(results, f, indent=2)

    print("Training completed, models saved to:", MODEL_DIR)
    return results

if __name__ == "__main__":
    train_all()

