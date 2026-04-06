import sys
import joblib
import pandas as pd
import json
import os

def detect_anomaly(sv, prod_ratio, cv, today_progress, is_critical):
    # Base paths
    base_path = os.path.dirname(os.path.abspath(__file__))
    model_path = os.path.join(base_path, 'public', 'cppts_iforest_model.pkl')
    scaler_path = os.path.join(base_path, 'public', 'cppts_scaler.pkl')

    try:
        # Load model and scaler
        model = joblib.load(model_path)
        scaler = joblib.load(scaler_path)

        # Prepare input data
        # Feature order must match scaler: ['SV', 'ProdRatio', 'CV', 'TodayProgress', 'IsCritical']
        input_data = pd.DataFrame([[
            float(sv), 
            float(prod_ratio), 
            float(cv), 
            float(today_progress), 
            1.0 if str(is_critical).lower() in ['true', '1', 'yes'] else 0.0
        ]], columns=['SV', 'ProdRatio', 'CV', 'TodayProgress', 'IsCritical'])

        # Scale input
        scaled_data = scaler.transform(input_data)

        # Predict
        # Isolation Forest returns -1 for anomalies and 1 for normal
        prediction = model.predict(scaled_data)[0]
        score = model.decision_function(scaled_data)[0]

        return {
            "success": True,
            "is_anomaly": bool(prediction == -1),
            "anomaly_score": float(score)
        }

    except Exception as e:
        return {
            "success": False,
            "error": str(e)
        }

if __name__ == "__main__":
    if len(sys.argv) < 6:
        print(json.dumps({"success": False, "error": "Insufficient arguments"}))
        sys.exit(1)

    # Arguments: sv, prod_ratio, cv, today_progress, is_critical
    result = detect_anomaly(sys.argv[1], sys.argv[2], sys.argv[3], sys.argv[4], sys.argv[5])
    print(json.dumps(result))
