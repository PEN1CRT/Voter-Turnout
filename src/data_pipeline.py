# src/data_pipeline.py
import pandas as pd
import numpy as np
from sklearn.impute import SimpleImputer
from sklearn.preprocessing import StandardScaler, OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from utils import compute_turnout

DATA_PATH = "../data/inec_2015_2019_2023_state.csv"  # <- replace if necessary

def load_data(path=DATA_PATH):
    """Load CSV and compute turnout_pct. Caller should check path exists."""
    df = pd.read_csv(path)
    df = compute_turnout(df)
    # ensure columns present (raise helpful error if not)
    required = {'state','year','registered_voters','votes_cast'}
    missing = required - set(df.columns)
    if missing:
        raise ValueError(f"Dataset missing required columns: {missing}")
    # normalize state names
    df['state'] = df['state'].astype(str).str.strip()
    return df

def create_lag_features(df):
    """Create prev_turnout per state (lag last election)."""
    df = df.sort_values(['state','year']).reset_index(drop=True)
    df['prev_turnout'] = df.groupby('state')['turnout_pct'].shift(1)
    # fill prev_turnout with state mean or global mean if NA
    df['prev_turnout'] = df.groupby('state')['prev_turnout'].transform(lambda x: x.fillna(x.mean()))
    df['prev_turnout'] = df['prev_turnout'].fillna(df['turnout_pct'].mean())
    return df

def get_feature_columns():
    # Customize this list according to your available columns in CSV
    numeric_features = ['registered_voters', 'prev_turnout',
                        'literacy_rate', 'unemployment_rate',
                        'median_income', 'urban_pct', 'security_index',
                        'party_competitiveness']
    categorical_features = ['state']
    return numeric_features, categorical_features

def build_preprocessor(numeric_features, categorical_features):
    """Return a ColumnTransformer that imputes/scales numeric and one-hot encodes categorical."""
    numeric_transformer = Pipeline(steps=[
        ('imputer', SimpleImputer(strategy='median')),
        ('scaler', StandardScaler())
    ])
    categorical_transformer = Pipeline(steps=[
        ('imputer', SimpleImputer(strategy='most_frequent')),
        ('onehot', OneHotEncoder(handle_unknown='ignore'))
    ])
    preprocessor = ColumnTransformer(transformers=[
        ('num', numeric_transformer, numeric_features),
        ('cat', categorical_transformer, categorical_features)
    ])
    return preprocessor

def prepare_train_test(df, test_year=2023):
    """Split dataset: training years < test_year, test set = test_year."""
    df = create_lag_features(df)
    numeric, categorical = get_feature_columns()
    features = numeric + categorical
    train_df = df[df['year'] < test_year].copy()
    test_df = df[df['year'] == test_year].copy()
    X_train = train_df[features]
    y_train = train_df['turnout_pct']
    X_test = test_df[features]
    y_test = test_df['turnout_pct']
    return X_train, X_test, y_train, y_test, build_preprocessor(numeric, categorical)

