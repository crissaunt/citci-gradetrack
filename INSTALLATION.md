# Installation & Local Setup Guide

Welcome to the **CITCI GradeTrack** system installation guide. Follow these step-by-step instructions to set up the grading management system and the AI forecasting service on your local computer.

---

## 📋 Prerequisites

Before you start, make sure you have installed:

*   **PHP** (Version 8.2 or higher)
*   **Composer** (PHP Package Manager)
*   **MySQL / MariaDB** database server
*   **Python** (Version 3.9 or higher, with `pip` package installer)

---

## 🚀 Step-by-Step Installation

### Part 1: Set Up the Web Application (Laravel)

1.  **Clone or Open the Project Directory**
    Ensure you are in the project's root folder (`citci-gradetrack`).

2.  **Configure Environment Settings**
    Copy the sample configuration file to create your own local settings file:
    ```bash
    copy .env.example .env
    ```
    *(For Linux or macOS: `cp .env.example .env`)*

3.  **Configure the Database Details**
    Open your newly created `.env` file in a text editor. Look for the database configuration block and edit it to match your MySQL server settings:
    ```ini
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=citci_gradetrack
    DB_USERNAME=your_mysql_username
    DB_PASSWORD=your_mysql_password
    ```
    *Note: Create a blank schema named `citci_gradetrack` in your database manager (such as phpMyAdmin, DBeaver, or command line).*

4.  **Install PHP Dependencies**
    Run Composer to install all framework and package libraries:
    ```bash
    composer install
    ```

5.  **Generate a Unique Application Key**
    Generate a security key for Laravel:
    ```bash
    php artisan key:generate
    ```

6.  **Create Database Tables & Populate Demo Accounts**
    Run the migrations and seeders to set up the database tables and import test data:
    ```bash
    php artisan migrate:fresh --seed
    ```

7.  **Run the Web Server**
    Start the local development server:
    ```bash
    php artisan serve
    ```
    Your web application is now active at **`http://127.0.0.1:8000`**.

---

### Part 2: Set Up the Forecasting Service (Python API)

1.  **Navigate to the Forecasting Service Folder**
    Open a new terminal window and enter:
    ```bash
    cd forecasting-service
    ```

2.  **Create a Virtual Environment (Optional but Recommended)**
    Create a clean sandbox environment for Python packages:
    ```bash
    python -m venv venv
    ```
    To activate the environment:
    *   **Windows (PowerShell):** `.\venv\Scripts\Activate.ps1`
    *   **Windows (CMD):** `.\venv\Scripts\activate.bat`
    *   **macOS / Linux:** `source venv/bin/activate`

3.  **Install Python Libraries**
    Install the machine learning packages and the server wrapper:
    ```bash
    pip install -r requirements.txt
    ```

4.  **Train the Prediction Model**
    Run the training script to generate the prediction weights:
    ```bash
    python train.py
    ```
    *This generates the `logistic_model.pkl` binary inside the `model/` directory.*

5.  **Start the Python Microservice**
    Run the Flask backend server:
    ```bash
    python app.py
    ```
    The forecasting API is now running locally on **`http://127.0.0.1:8001`**.

---

## 🔐 Sample Demo Accounts

When the database is populated via `--seed`, the following logins are ready to test:

### 1. Administrator
*   **Email:** `admin@citci.edu.ph`
*   **Password:** `password123`

### 2. Instructor
*   **Email:** `instructor1@citci.edu.ph`
*   **Password:** `password123`

### 3. Student
*   **Email:** `student1@citci.edu.ph` (through `student20@citci.edu.ph`)
*   **Password:** `password123`
*   **Student ID:** `2025-00001` (through `2025-00020`)

---

## 🛠️ Troubleshooting

### 1. "Call to undefined function connection() on null" or DB Errors
Make sure that your MySQL database server is running and that the `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` settings in your `.env` file match your database credentials exactly.

### 2. Predictions display a 500 error or fail to fetch
Ensure the python microservice is running on port `8001`. If it's running on a different port, update the `FORECAST_SERVICE_URL` variable inside your `.env` file.

### 3. View template changes are not showing up in the browser
Clear Laravel's compiled blade view files:
```bash
php artisan view:clear
```
