# CITCI GradeTrack System

## What is CITCI GradeTrack?

CITCI GradeTrack is a digital grade management system designed for CITCI (College of Information Technology and Computer Studies). It helps instructors record student grades, tracks student performance over time, and can predict which students might need extra help before they fall behind.

Think of it as a smart grade book that lives on the internet. Instead of writing grades in a notebook or spreadsheet, instructors enter them online. The system automatically calculates final grades and can flag students who may be at risk of failing.

---

## Who Uses This System?

There are three types of users in the system. Each person has a different role and sees different options:

| Role | Who They Are | What They Do |
|------|--------------|--------------|
| **Admin** | System administrator | Manages departments, manages user accounts, views reports |
| **Instructor** | Professor or teacher | Creates subjects, records grades, views class performance |
| **Student** | Enrolled learner | Views their own grades, sees performance predictions |

---

## Understanding the Important Terms

Before using the system, here are some terms you will see. We kept them simple:

| Term | What It Means |
|------|---------------|
| **Subject** | A class or course, like "Introduction to Computing" or "Data Structures" |
| **Semester** | A school term, like "1st Semester, School Year 2025-2026" |
| **Department** | A group of related subjects, like "BSIT" or "BSCS" |
| **Assessment** | A specific graded activity, like a quiz, exam, or project |
| **Assessment Category** | A group of related assessments, like "Quizzes", "Midterm Exams", or "Final Exams" |
| **Enrollment** | The record that shows a student is taking a subject for a semester |
| **Grade** | The score a student earned on one assessment |
| **Forecast** | A prediction that tells if a student is likely to pass or struggle |
| **Audit Log** | A record of who changed what and when (for safety and tracking) |

---

## How the System Works

### For the Administrator

1. **Set Up Departments**
   - Add the departments in the school (e.g., BSIT, BSCS, BSIS, ACT)
   - Each department has a short code and a description

2. **Create User Accounts**
   - Add instructors and students to the system
   - Assign each person to the correct department
   - Instructors get an employee ID; students get a student ID

3. **Manage School Calendar**
   - Create semesters (1st Semester, 2nd Semester)
   - Mark the current semester so the system knows which records to show
   - Set the start and end dates for each term

4. **View Reports**
   - See how the system is being used
   - Check audit logs to see who made changes

### For the Instructor

1. **Create a Subject**
   - Choose a department and semester
   - Enter the subject code (e.g., CS101) and name
   - Set the number of units and a description
   - The subject is now ready for students to enroll

2. **Set Up Grading Categories**
   - Create categories like "Quizzes", "Performance Tasks", and "Major Exams"
   - Assign a weight to each category (e.g., Quizzes = 30%, Major Exams = 50%)

3. **Add Assessments**
   - Inside each category, add specific graded activities
   - Enter the total possible score for each assessment
   - Example: "Quiz 1" with a total score of 20 points

4. **Record Grades**
   - View the list of enrolled students for the subject
   - Enter each student's score for every assessment
   - The system automatically calculates percentages and weighted grades

5. **See Predictions**
   - View which students are at risk of failing
   - Use this information to give extra help early

### For the Student

1. **View Your Grades**
   - See all your grades for each subject you are enrolled in
   - Check your final grade for the semester

2. **See Your Status**
   - View if you are predicted to pass or if you need extra help
   - The system uses your current grades to estimate your final outcome

---

## What the Forecasting Feature Does

The system includes a machine learning model that looks at a student's grades throughout the semester and predicts whether the student is likely to pass or fail.

- **Low Risk:** The student is on track to pass.
- **Moderate Risk:** The student might struggle but can still improve with effort.
- **High Risk:** The student is likely to fail without immediate help.
- **Critical Risk:** The student is almost certain to fail and needs urgent support.

This feature helps instructors spot problems early, before the final grade is too low to fix.

---

## How Data Gets Into the System

The system comes with sample data for testing. To set it up on your computer:

1. **Install PHP** (version 8.2 or newer)
2. **Install Composer** (a tool that installs the required software)
3. **Install MySQL** (a database system to store all the data)
4. **Copy the example settings** from `.env.example` to a new file called `.env`
5. **Update the database name and password** inside the `.env` file
6. **Run the setup command** that builds the database tables and adds sample users

For detailed technical setup steps, refer to the technical documentation or ask your system administrator.

---

## Important Notes for Non-Technical Users

- **No Internet Required After Setup:** Once the system is set up on your school's computer or server, you can use it without an internet connection (it works on a local network).
- **Secure Access:** Every person needs their own account. The system remembers who does what, so changes can always be traced back to the right person.
- **Backup Your Data:** Ask your administrator to back up the database regularly, just like you would back up important files on your computer.
- **Passwords:** Use the password your administrator gave you. If you forget it, ask the administrator to reset it.

---

## Sample Test Accounts

When the system is first set up with sample data, you can log in with these accounts:

**Administrator**
- Email: admin@citci.edu.ph
- Password: password123

**Instructors**
- Email: instructor1@citci.edu.ph
- Password: password123

**Students**
- Email: student1@citci.edu.ph through student20@citci.edu.ph
- Password: password123
- Student IDs: 2025-00001 through 2025-00020

---

## Getting Help

If something is not working or you have questions:
1. Ask your system administrator first.
2. If the administrator needs technical help, they can find more details in the project's technical files.

---

*This system is built with love for the CITCI community.*
