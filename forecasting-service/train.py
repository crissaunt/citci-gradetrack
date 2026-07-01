import os
import pickle
import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, precision_score, recall_score, f1_score

# Ensure folders exist
os.makedirs('data', exist_ok=True)
os.makedirs('model', exist_ok=True)

csv_path = 'data/grades.csv'

# Generate synthetic dataset if not exists
if not os.path.exists(csv_path):
    print("Generating synthetic grade dataset...")
    np.random.seed(42)
    n_samples = 250
    
    # Generate realistic ranges for Filipino college student grades
    # (Here represented as percentage grades 50-98%)
    quiz_avg = np.random.uniform(52, 98, n_samples)
    performance_task_score = np.random.uniform(55, 98, n_samples)
    exam_score = np.random.uniform(45, 96, n_samples)
    historical_grade_trend = np.random.uniform(60, 95, n_samples)
    
    # Calculate logit: lower scores = higher risk
    # Centered around passing score of 75%
    z = -0.08 * (quiz_avg - 75) - 0.06 * (performance_task_score - 75) - 0.12 * (exam_score - 75) - 0.04 * (historical_grade_trend - 75)
    # Add random noise to simulate complexity
    z += np.random.normal(0, 0.6, n_samples)
    
    # Sigmoid function for probability
    prob = 1 / (1 + np.exp(-z))
    at_risk = (prob > 0.5).astype(int)
    
    df = pd.DataFrame({
        'student_id': range(101, 101 + n_samples),
        'quiz_avg': np.round(quiz_avg, 2),
        'performance_task_score': np.round(performance_task_score, 2),
        'exam_score': np.round(exam_score, 2),
        'historical_grade_trend': np.round(historical_grade_trend, 2),
        'at_risk': at_risk
    })
    df.to_csv(csv_path, index=False)
    print(f"Dataset saved to {csv_path} with {n_samples} samples.")

# Load dataset
df = pd.read_csv(csv_path)
X = df[['quiz_avg', 'performance_task_score', 'exam_score', 'historical_grade_trend']]
y = df['at_risk']

# Split data (80/20 stratified split)
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42, stratify=y)

# Train Logistic Regression model
print("Training Logistic Regression model...")
model = LogisticRegression(class_weight='balanced')
model.fit(X_train, y_train)

# Predict and evaluate
y_pred = model.predict(X_test)
accuracy = accuracy_score(y_test, y_pred)
precision = precision_score(y_test, y_pred)
recall = recall_score(y_test, y_pred)
f1 = f1_score(y_test, y_pred)

print("\nModel Evaluation Metrics:")
print(f"Accuracy:  {accuracy:.4f}")
print(f"Precision: {precision:.4f}")
print(f"Recall:    {recall:.4f}")
print(f"F1-Score:  {f1:.4f}")
print(f"Coefficients: {dict(zip(X.columns, np.round(model.coef_[0], 4)))}")
print(f"Intercept:    {model.intercept_[0]:.4f}")

# Save the trained model
model_path = 'model/logistic_model.pkl'
with open(model_path, 'wb') as f:
    pickle.dump(model, f)
print(f"Model saved successfully to {model_path}")
