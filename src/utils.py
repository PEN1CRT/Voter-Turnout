# src/utils.py
import numpy as np
import pandas as pd
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score

def compute_turnout(df):
    """Add turnout_pct to a dataframe with votes_cast and registered_voters."""
    df = df.copy()
    df['turnout_pct'] = 100.0 * df['votes_cast'] / df['registered_voters']
    return df

def mape(y_true, y_pred):
    y_true = np.array(y_true)
    y_pred = np.array(y_pred)
    mask = y_true != 0
    if mask.sum() == 0:
        return np.nan
    return np.mean(np.abs((y_true[mask] - y_pred[mask]) / y_true[mask])) * 100

def evaluate_regression(y_true, y_pred):
    return {
        'MAE': float(mean_absolute_error(y_true, y_pred)),
        'RMSE': float(mean_squared_error(y_true, y_pred, squared=False)),
        'R2': float(r2_score(y_true, y_pred)),
        'MAPE': float(mape(y_true, y_pred))
    }

