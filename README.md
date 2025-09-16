# 🎓 University Registration Mini Project  

This project is a **mini web application** that allows students to register for university admission by filling out a form. The data is validated and securely stored in a MySQL database.  

---

## 📌 Features  

### 🖥️ Frontend (HTML/CSS)  
- A **home page** presenting the university, services, and useful information.  
- A **registration form page** where students can submit their details.  
- Responsive design with **Font Awesome** icons and Google Fonts.  
- Sections for services (scholarship, events, library, rectorate, etc.) and contact details.  

### ⚙️ Backend (PHP + MySQL)  
- Secure connection to the MySQL database.  
- Input validation:  
  - Required fields check.  
  - Email format validation.  
  - BAC score must be numeric and between `0` and `20`.  
  - Maximum length restrictions for each field.  
- Duplicate check: prevents registration with the same **email** or **BAC code**.  
- Uses **prepared statements** to prevent SQL injection.  
- Returns meaningful messages (e.g., successful registration, duplicate entry, invalid input).  

---

## 🛠️ Technologies Used  
- **Frontend:** HTML5, CSS3, Font Awesome, Google Fonts  
- **Backend:** PHP 7+  
- **Database:** MySQL  
- **Web Server:** Apache (XAMPP / WAMP / LAMP)  

---

## 📂 Project Structure  

**File descriptions**
- `index.html` — Main landing page with university info, services, and links.
- `inscription.html` — Form page where students enter `nom`, `prenom`, `bac`, `code_bac`, `email`, and `region`.
- `process.php` — Server-side script that receives form POST, validates inputs, checks duplicates, and inserts into the database using prepared statements.
- `style.css` / `stylee.css` — CSS files for styling the pages.
- `im.png` — Logo image used in the header.
- `students.sql` — SQL script to create the `mnipro` database and `students` table (see below).

---
## 🗄️ Create the database  

```sql
CREATE DATABASE IF NOT EXISTS mnipro;
USE mnipro;

-- Create the students table
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  bac FLOAT NOT NULL CHECK (bac >= 0 AND bac <= 20),
  code_bac VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL UNIQUE,
  region VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
