import streamlit as st
import pandas as pd
from sklearn.model_selection import TimeSeriesSplit
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score
from sklearn.ensemble import RandomForestRegressor, GradientBoostingRegressor
from sklearn.linear_model import LinearRegression
from flask import Flask, request, jsonify

app = Flask(__name__)
@app.route('/modelling', methods=['POST'])
def modelling():
    data = request.get_json()
    
st.set_page_config(page_title="Voter Turnout Prediction Interface", layout="centered")

st.title("Predictive Analytics System for Voter Turnout")
st.markdown(
    "This interface allows users to train and evaluate machine learning models "
    "for predicting sub-national voter turnout in Nigeria."
)

# File upload
uploaded_file = st.file_uploader(
    "Upload processed voter turnout dataset (CSV)", type=["csv"]
)

if uploaded_file:
    data = pd.read_csv(uploaded_file)
    st.success("Dataset uploaded successfully")

    st.subheader("Dataset Preview")
    st.dataframe(data)

    if "turnout" not in data.columns:
        st.error("Dataset must contain a 'turnout' column")
    else:
        X = data.drop(columns=["turnout"])
        y = data["turnout"]

        st.subheader("Model Selection")
        selected_models = st.multiselect(
            "Choose regression models",
            ["Linear Regression", "Random Forest", "Gradient Boosting"],
            default=["Random Forest", "Gradient Boosting","Linear Regression"]
        )
        n_splits = st.slider(
            "Time Series Cross-Validation Splits", 2, 5, 3
        )

        if st.button("Train and Evaluate Models"):
            tscv = TimeSeriesSplit(n_splits=n_splits)
            results = {}

            for model_name in selected_models:
                if model_name == "Linear Regression":
                    model = LinearRegression()
                elif model_name == "Random Forest":
                    model = RandomForestRegressor(
                        n_estimators=200, random_state=42
                    )
                else:
                    model = GradientBoostingRegressor(random_state=42)

                mae_list, rmse_list, r2_list = [], [], []

                for train_idx, test_idx in tscv.split(X):
                    X_train, X_test = X.iloc[train_idx], X.iloc[test_idx]
                    y_train, y_test = y.iloc[train_idx], y.iloc[test_idx]

                    model.fit(X_train, y_train)
                    preds = model.predict(X_test)

                    mae_list.append(
                        mean_absolute_error(y_test, preds)
                    )

                    # ---- RMSE CALCULATION ----
                    mse = mean_squared_error(y_test, preds)
                    rmse_list.append(mse ** 0.5)

                    r2_list.append(
                        r2_score(y_test, preds)
                    )

                results[model_name] = {
                    "MAE": round(sum(mae_list) / len(mae_list), 3),
                    "RMSE": round(sum(rmse_list) / len(rmse_list), 3),
                    "R²": round(sum(r2_list) / len(r2_list), 3)
                }

            st.subheader("Evaluation Results")
            results_df = pd.DataFrame(results).T
            st.table(results_df)

            best_model = results_df["RMSE"].idxmin()
            st.success(f"Best performing model: {best_model}")

            # ---------------- VISUALISATION SECTION ----------------
            import altair as alt

            st.subheader("Model Performance Comparison by Metric")

            # Prepare data
            chart_data = results_df.reset_index().rename(
                columns={"index": "Model"}
            ).melt(
                id_vars="Model",
                value_vars=["MAE", "RMSE", "R²"],
                var_name="Metric",
                value_name="Score"
            )

            # Base bar chart (REMOVE x-axis labels here)
            base = alt.Chart(chart_data).mark_bar().encode(
            x=alt.X(
                "Model:N",
                title=None,
                axis=alt.Axis(labels=False, ticks=False)
            ),
                y=alt.Y("Score:Q", title="Metric Value"),
                color=alt.Color(
                "Model:N",
                scale=alt.Scale(
                    domain=[
                        "Gradient Boosting",
                        "Random Forest",
                        "Linear Regression"
                    ],
                    range=[
                        "#1F77B4",  # Steel Blue
                        "#2CA02C",  # Forest Green
                        "#FF7F0E"   # Pumpkin Orange
                    ]
                ),
                legend=alt.Legend(title="Regression Models")
                ),
                tooltip=["Model", "Metric", "Score"]
            ).properties(
                width=220,
                height=350
            )

            # Facet by metric
            chart = base.facet(
                column=alt.Column(
                    "Metric:N",
                    title=None,
                    header=alt.Header(orient="bottom", labelOrient="bottom")
                )
            )

            st.altair_chart(chart, use_container_width=True)

            # ---------- MANUAL SHARED X-AXIS LABEL ----------
            st.markdown(
                """
                <div style="text-align:center; font-weight:600; margin-top:6px;">
                    Regression Models
                </div>
                """,
                unsafe_allow_html=True
            )
st.markdown("---")
st.caption("MSc Software Engineering Dissertation – Predictive Analytics System")
if __name__ == '__main__':
    # Execution of api through Run Flask server on localhost:5000.
    app.run(host='127.0.0.1', port=5000)
