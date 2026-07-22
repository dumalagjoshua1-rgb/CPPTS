import joblib
import json
import os

base_path = os.path.dirname(os.path.abspath(__file__))
model_path = os.path.join(base_path, 'public', 'cppts_iforest_model.pkl')
scaler_path = os.path.join(base_path, 'public', 'cppts_scaler.pkl')

try:
    model = joblib.load(model_path)
    scaler = joblib.load(scaler_path)
    
    info = {
        'model_type': str(type(model)),
        'n_estimators': model.n_estimators if hasattr(model, 'n_estimators') else None,
        'contamination': model.contamination if hasattr(model, 'contamination') else None,
        'scaler_type': str(type(scaler)),
        'scaler_mean': scaler.mean_.tolist() if hasattr(scaler, 'mean_') else None,
        'scaler_scale': scaler.scale_.tolist() if hasattr(scaler, 'scale_') else None,
        'model_features': model.n_features_in_ if hasattr(model, 'n_features_in_') else None
    }
    print(json.dumps(info, indent=2))
except Exception as e:
    print(f"Error: {e}")
