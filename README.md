# CITCI GradeTrack System

## What is CITCI GradeTrack?

CITCI GradeTrack is a digital grade management system designed for CITCI (College of Information Technology and Computer Studies). It helps instructors record student grades, tracks student performance over time, and can predict which students might need extra help before they fall behind.

Think of it as a smart grade book that lives on the internet. Instead of writing grades in a notebook or spreadsheet, instructors enter them online. The system automatically calculates final grades and can flag students who may be at risk of failing.

---

## Who Uses This System?

The system supports **5 distinct user roles** structured by organizational authority and data scope:

| Role | Scope | Purpose & Capabilities |
|------|-------|------------------------|
| **System Administrator** | Entire System | Technical configuration, all user accounts, colleges & departments, system settings, audit logs. |
| **Dean** | Assigned College (e.g. CITE, CHMT, CBA) | Academic leadership over their college, faculty loads, college subjects, student rosters, college-wide at-risk analytics. |
| **Department Head / Chair** | Assigned Department (e.g. BSIT, BSCS) | Curriculum subjects, assign instructors, view department instructors, department-level risk analysis. |
| **Instructor** | Assigned Classes | Dynamic gradebook, assessment weighting, grade recording, CSV import/export, class-level ML forecasting. |
| **Student** | Own Records | View grades, assessment breakdown, trend tracking, personalized early-warning notifications. |

---

## Organizational Structure

```text
                    SYSTEM ADMINISTRATOR
                             │ (All CITCI Colleges)
            ┌────────────────┴────────────────┐
            ▼                                 ▼
   DEAN: IT & Engineering (CITE)      DEAN: Business & Accountancy (CBA) ...
            │ (College Scope)                 │ (College Scope)
      ┌─────┴─────┐                           │
      ▼           ▼                           ▼
 DEPT HEAD   DEPT HEAD                   DEPT HEAD
   (BSIT)      (BSCS)                      (BSA)
      │           │                           │
      ▼           ▼                           ▼
 INSTRUCTORS INSTRUCTORS                 INSTRUCTORS
      │           │                           │
      ▼           ▼                           ▼
   STUDENTS    STUDENTS                    STUDENTS
```

---

## Understanding Important Terms

| Term | What It Means |
|------|---------------|
| **College** | Major academic unit (e.g. College of IT & Engineering, College of Business & Accountancy) |
| **Department / Program** | Specific degree program under a college (e.g. BSIT, BSCS, BSHM, BSA) |
| **Subject** | A class or course, like "IT101 - Introduction to Programming" |
| **Semester** | Academic term, like "1st Semester, School Year 2025-2026" |
| **Assessment** | Graded activity, like a quiz, exam, or performance task |
| **Gradebook** | Instructor portal for entering assessment scores and computing weighted transmutation grades |
| **Forecast** | Machine learning prediction estimating a student's risk level (*Low*, *Moderate*, *High*, *Critical*) |
| **Audit Log** | Chronological ledger of all system and grading actions for security and compliance |

---

## Sample Test Accounts

All accounts use the default password: `password123`

### 1. System Administrator
- **Email:** `admin@citci.edu.ph`

### 2. Deans (Dynamic per College)
- **CITE Dean (IT & Engineering):** `dean.cite@citci.edu.ph`
- **CHMT Dean (Hospitality & Tourism):** `dean.chmt@citci.edu.ph`
- **CBA Dean (Business & Accountancy):** `dean.cba@citci.edu.ph`

### 3. Department Heads / Chairs
- **BSIT Chair (CITE):** `head.it@citci.edu.ph`
- **BSCS Chair (CITE):** `head.cs@citci.edu.ph`
- **BSHM Chair (CHMT):** `head.hm@citci.edu.ph`
- **BSBA Chair (CBA):** `head.ba@citci.edu.ph`

### 4. Instructors
- **Prof. Maria Santos (BSIT):** `instructor1@citci.edu.ph`
- **Prof. Juan Dela Cruz (BSIT):** `instructor2@citci.edu.ph`
- **Prof. Ana Reyes (BSCS):** `instructor3@citci.edu.ph`
- **Prof. Carlos Garcia (BSIT):** `instructor4@citci.edu.ph`

### 5. Students
- **Emails:** `student1@citci.edu.ph` through `student20@citci.edu.ph`
- **Student IDs:** `2025-00001` through `2025-00020`

---

## Getting Help

If something is not working or you have questions:
1. Ask your system administrator first.
2. If the administrator needs technical help, they can find more details in the project's technical files.

---

*This system is built with love for the CITCI community.*
