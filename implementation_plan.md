# CITCI GradeTrack — Implementation Plan (Python Forecasting Service Integration)

This plan details migrating the **CITCI GradeTrack** codebase from the sibling `citci` directory to `citci-gradetrack`, setting up the Python/Flask Logistic Regression forecasting service, modifying the Laravel backend to communicate with the forecasting service via API, and updating the project's documentation.

---

## User Review Required

> [!IMPORTANT]
> **Forecasting API Integration:** The current Laravel service (`ForecastService.php`) uses a deterministic rule-based calculation. We will replace this with an HTTP call to the new Python Flask forecasting service running at `http://localhost:5000/predict`.
> 
> **Code Migration:** We will copy the existing Laravel 13 codebase from the sibling directory `citci` into the active workspace `citci-gradetrack`, then apply changes.

---

## Open Questions

> [!NOTE]
> There are no open questions. We will proceed with copying files and implementing the Flask API.

---

## Proposed Changes

### Component 1: Documentation & Core Setup

#### [MODIFY] [README.md](file:///c:/Users/Crissaunt/Documents/GitHub/citci-gradetrack/README.md)
- Overwrite with the new, XAMPP-focused, MariaDB-focused version of `README.md` provided in the request.

---

### Component 2: Code Migration
Copy all essential Laravel files and folders from `c:\Users\Crissaunt\Documents\GitHub\citci` to `c:\Users\Crissaunt\Documents\GitHub\citci-gradetrack`:
- `app/` (Controllers, Models, Providers, Services)
- `bootstrap/` (app.php, providers.php)
- `config/` (database.php, app.php, etc.)
- `database/` (migrations, seeders, factories)
- `public/` (index.php, CSS/JS builds)
- `resources/` (views, CSS/JS source files)
- `routes/` (web.php, console.php)
- `tests/` (Pest tests)
- `.env.example`, `composer.json`, `package.json`, `vite.config.js`

---

### Component 3: Python Forecasting Service

#### [NEW] [requirements.txt](file:///c:/Users/Crissaunt/Documents/GitHub/citci-gradetrack/forecasting-service/requirements.txt)
Define Python dependencies:
- `scikit-learn`
- `pandas`
- `numpy`
- `flask`

#### [NEW] [grades.csv](file:///c:/Users/Crissaunt/Documents/GitHub/citci-gradetrack/forecasting-service/data/grades.csv)
Generate a synthetic dataset of 200+ student grades to train the logistic regression model.
Features: `student_id`, `quiz_avg`, `performance_task_score`, `exam_score`, `historical_grade_trend`, `at_risk`.

#### [NEW] [train.py](file:///c:/Users/Crissaunt/Documents/GitHub/citci-gradetrack/forecasting-service/train.py)
Python script to load the CSV, train a Logistic Regression model using `scikit-learn`, evaluate it (accuracy, precision, recall, F1), and save the trained model as a serialized pickle file `model/logistic_model.pkl`.

#### [NEW] [app.py](file:///c:/Users/Crissaunt/Documents/GitHub/citci-gradetrack/forecasting-service/app.py)
Flask API server:
- Endpoint: `POST /predict`
- Loads `model/logistic_model.pkl`
- Validates the incoming JSON data
- Returns probability, risk level ('Low', 'Moderate', 'High', 'Critical'), and contributing factors.

---

### Component 4: Laravel Integration

#### [MODIFY] [ForecastService.php](file:///c:/Users/Crissaunt/Documents/GitHub/citci-gradetrack/app/Services/ForecastService.php)
Modify the service to:
- Make an HTTP POST call to `http://localhost:5000/predict` using Laravel's `Http` client.
- Map the output features (`written_works_pct` as `quiz_avg`, `performance_tasks_pct` as `performance_task_score`, `major_exams_pct` as `exam_score`, and `overall_weighted_avg` as `historical_grade_trend`).
- Update `risk_level` and `probability` based on the API response.
- Log audit info and trigger database notifications.

---

## Verification Plan

### Automated Tests
- Run Pest feature tests: `php artisan test`

### Manual Verification
1. Run `python train.py` to train the Logistic Regression model.
2. Start Flask: `python app.py`
3. Send a test POST request to `http://localhost:5000/predict` using curl or HTTP client.
4. Perform seed refresh on the Laravel app: `php artisan migrate:fresh --seed`.
5. Trigger forecasting from the Instructor Dashboard and verify at-risk flags and notifications.
