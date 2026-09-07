import os
import pickle
import numpy as np
from flask import Flask, request, jsonify

app = Flask(__name__)

model_path = os.path.join(os.path.dirname(__file__), 'model', 'logistic_model.pkl')
model = None

def load_model():
    global model
    if os.path.exists(model_path):
        try:
            with open(model_path, 'rb') as f:
                model = pickle.load(f)
            print("Model loaded successfully.")
        except Exception as e:
            print(f"Error loading model: {e}")
    else:
        print("Warning: Model file not found. Run train.py first.")

# Load the model on startup
load_model()

@app.route('/health', methods=['GET'])
def health():
    return jsonify({
        "status": "healthy",
        "model_loaded": model is not None,
        "model_version": "logistic-regression-1.0"
    })

@app.route('/predict', methods=['POST'])
def predict():
    global model
    if model is None:
        load_model()
        if model is None:
            return jsonify({"error": "Trained model not found. Run train.py first."}), 500

    try:
        data = request.get_json(force=True)
    except Exception:
        return jsonify({"error": "Invalid JSON payload"}), 400

    required_fields = ['quiz_avg', 'performance_task_score', 'exam_score', 'historical_grade_trend']
    for field in required_fields:
        if field not in data:
            return jsonify({"error": f"Missing required field: {field}"}), 400

    student_id = data.get('student_id', 0)
    
    try:
        quiz_avg = float(data['quiz_avg'])
        pt_score = float(data['performance_task_score'])
        exam_score = float(data['exam_score'])
        hist_trend = float(data['historical_grade_trend'])
    except ValueError:
        return jsonify({"error": "Invalid numeric values in payload"}), 400

    # Reshape features for prediction
    features = np.array([[quiz_avg, pt_score, exam_score, hist_trend]])

    # Calculate probability of being at risk (class 1)
    probability = float(model.predict_proba(features)[0][1])
    is_at_risk = probability >= 0.70

    if probability >= 0.85:
        risk_level = 'Critical'
    elif probability >= 0.70:
        risk_level = 'High'
    elif probability >= 0.50:
        risk_level = 'Moderate'
    else:
        risk_level = 'Low'

    # Compute contribution percentages
    coef = model.coef_[0]
    raw_contribs = {
        'quiz_avg': float(abs(coef[0] * (100 - quiz_avg))),
        'performance_task_score': float(abs(coef[1] * (100 - pt_score))),
        'exam_score': float(abs(coef[2] * (100 - exam_score))),
        'historical_grade_trend': float(abs(coef[3] * (100 - hist_trend))),
    }

    # Normalize contributions to sum to 100%
    total_contrib = sum(raw_contribs.values())
    if total_contrib > 0:
        contributing_factors = {k: round((v / total_contrib) * 100, 1) for k, v in raw_contribs.items()}
    else:
        contributing_factors = {k: 25.0 for k in raw_contribs}

    # Generate custom advice/recommendations
    if is_at_risk:
        worst_feature = max(raw_contribs, key=raw_contribs.get)
        worst_name = worst_feature.replace('_', ' ')
        recommendation = f"Flagged as {risk_level} Risk. The primary driver is lower performance in {worst_name}. Recommend immediate remedial sessions, tutoring, or consultation with your instructor."
    else:
        recommendation = "Low Risk. Performing satisfactorily. Keep up the good work and check grade summaries regularly."

    response = {
        'student_id': student_id,
        'at_risk': is_at_risk,
        'probability': round(probability, 4),
        'risk_level': risk_level,
        'contributing_factors': contributing_factors,
        'input_features': {
            'quiz_avg': quiz_avg,
            'performance_task_score': pt_score,
            'exam_score': exam_score,
            'historical_grade_trend': hist_trend
        },
        'recommendation': recommendation,
        'model_version': 'logistic-regression-1.0'
    }

    return jsonify(response)

if __name__ == '__main__':
    app.run(host='127.0.0.1', port=8001, debug=True)
