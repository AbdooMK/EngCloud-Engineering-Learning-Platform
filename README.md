<!--
  EngCloud — Engineering Learning Platform
  Repository documentation
-->

<p align="center">
  <img src="images/logo.png" alt="EngCloud logo" width="150">
</p>

<h1 align="center">EngCloud</h1>

<p align="center">
  <strong>Engineering Learning Platform</strong><br>
  A centralized learning space for engineering students, academic resources, and course administration.
</p>

<p align="center">
  <a href="https://github.com/AbdooMK/EngCloud-Engineering-Learning-Platform">
    <img src="https://img.shields.io/badge/Project-EngCloud-2563EB?style=for-the-badge" alt="EngCloud project">
  </a>
  <img src="https://img.shields.io/badge/Backend-PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Frontend-HTML%20%7C%20CSS%20%7C%20JavaScript-E34F26?style=for-the-badge" alt="Frontend">
  <img src="https://img.shields.io/badge/UI-Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
</p>

<p align="center">
  <a href="#about">About</a> •
  <a href="#features">Features</a> •
  <a href="#technology">Technology</a> •
  <a href="#application-flow">Application Flow</a> •
  <a href="#getting-started">Getting Started</a>
</p>

---

## About

**EngCloud** is a web-based e-learning platform created to make engineering course resources easier to organize, access, and manage.

Instead of relying on scattered sources for lecture materials and academic updates, students can use one structured portal to find resources related to their academic program. Content is organized by **department, specialization, study level, academic year, semester, and subject**.

The project combines a student-facing learning portal with an administrative workspace for academic information and resource coordination.

## Features

### Student Portal

| Capability | Description |
|---|---|
| Guided registration | Collects account details and academic information through a multi-step registration flow. |
| Account access | Session-based login, logout, and access checks on student pages. |
| Personalized courses | Displays course lists based on the student's department and study level. |
| Academic-year browsing | Lets students switch between available academic years. |
| Semester organization | Separates first-semester and second-semester courses. |
| Video lessons | Provides a course video catalogue and dedicated lesson pages. |
| Lecture recordings | Lists audio recordings with listening and download options. |
| Books and materials | Provides downloadable course-related documents. |
| Summaries | Organizes supplementary study summaries by course context. |
| Previous exams | Provides access to past examination files. |
| Academic announcements | Displays news targeted to a department and study level. |
| Report submission | Allows students to submit PDF reports through an upload form. |

### Administrative Workspace

The repository includes dashboard pages for academic administration and records, including:

- Navigation through departments, specializations, and study levels.
- Academic announcement creation and management.
- Student records and professor listings.
- Report-submission browsing.
- Administrative pages for navigating academic resources.

> The repository contains the application pages, but the database schema and initial academic records are not included. See [Database Setup](#database-setup) before attempting to run the project.

## Technology

| Area | Stack |
|---|---|
| Server-side application | PHP |
| Database | MySQL |
| Database connectivity | PHP Data Objects (PDO) |
| Frontend | HTML5, CSS3, JavaScript |
| UI framework | Bootstrap |
| Icons | Bootstrap Icons, Font Awesome |
| Animations | Animate.css, WOW.js |
| Local environment | Apache, XAMPP |

### Implementation Notes

- PHP renders the application pages and handles form submissions and session state.
- MySQL stores user, academic, course, and educational-resource data.
- PDO is used for database connectivity, including parameterized queries in key data workflows.
- The current project is a **server-rendered PHP application**. It does not currently expose a separately documented REST API.

## Application Flow

The student journey follows the academic information collected during registration and the content structure used throughout the platform.

```mermaid
flowchart TD
    A["Landing Page"] --> B["Student Registration"]
    B --> C["Account Details"]
    C --> D["Department Selection"]
    D --> E["University Information"]
    E --> F["Login"]
    F --> G["Personalized Course Catalogue"]
    G --> H["Choose Academic Year"]
    H --> I["Choose Semester and Subject"]
    I --> J["Learning Resources"]
    J --> K["Videos"]
    J --> L["Recordings"]
    J --> M["Books and Summaries"]
    J --> N["Previous Exams"]
    F --> O["Academic News"]
    F --> P["Report Submission"]
```

## Project Structure

A high-level view of the repository:

```text
EngCloud/
├── assets/             # Bootstrap and supporting frontend libraries
├── books/              # Book-related assets
├── connect/
│   └── connect.php     # PDO database connection
├── dashboard/          # Administrative pages
├── css/                # Page and component stylesheets
├── images/             # Logos, illustrations, and interface assets
├── js/                 # Client-side scripts
├── pastEXAMS/          # Exam-related assets
├── summaries/          # Summary-related assets
├── videos/             # Video-related assets
│
├── main.php             # Public landing page
├── register.php         # Registration details
├── register2.php        # Department selection
├── stdAcc.php           # University information
├── login.php            # Login
├── logout.php           # Logout
├── courses.php          # Course catalogue
├── courses2.php         # Academic-year course catalogue
├── videos.php           # Video catalogue
├── videoPage.php        # Video lesson page
├── Recordings.php       # Lecture recordings
├── recordPage.php       # Recording page
├── Books.php            # Books and materials
├── summaries.php        # Course summaries
├── Exams.php            # Previous exams
├── news.php             # Academic announcements
└── subrep.php           # Student report submission
```

## Getting Started

### Requirements

- PHP with the **PDO MySQL** extension enabled.
- MySQL or MariaDB.
- Apache web server.
- XAMPP or an equivalent local PHP environment.

### 1. Clone the repository

```bash
git clone https://github.com/AbdooMK/EngCloud-Engineering-Learning-Platform.git
```

### 2. Place it in the web root

For XAMPP on Windows, place the project folder under:

```text
C:\xampp\htdocs\
```

### 3. Configure the database connection

The current connection settings are in `connect/connect.php`:

```php
$dsn = 'mysql:host=localhost;dbname=engcloud1';
$user = 'root';
$pass = '';
```

Update these values to match your local MySQL configuration.

### 4. Import the database

Create the `engcloud1` database and import the database schema and the academic records required by the application.

**Important:** A database export, schema, and seed data are not currently included in this repository. The application cannot be fully initialized from a fresh clone until a compatible database is provided.

### 5. Run the application

Start Apache and MySQL from the XAMPP Control Panel, then visit:

```text
http://localhost/EngCloud-Engineering-Learning-Platform/main.php
```

## Security and Production Readiness

This repository reflects an academic project implementation and should not be considered production-hardened. Before deploying it publicly, review and improve the following areas:

- Replace MD5 password handling with PHP's `password_hash()` and `password_verify()`.
- Enforce administrator authorization checks on every administrative action and route; a logged-in session alone should not grant administrator privileges.
- Validate uploaded files on the server, including MIME type, extension, size, and storage location.
- Move database credentials out of source code and use environment-based configuration.
- Escape dynamic output to reduce cross-site scripting (XSS) risks.
- Add CSRF protection to state-changing forms.
- Provide a versioned database schema and reproducible seed data.

## Project Status

EngCloud is an academic web application demonstrating a complete set of core e-learning workflows, including student registration, course browsing, educational-resource access, announcements, report submission, and administrative pages.

The codebase can be extended with stronger authorization, improved validation, database migrations, and a more modular application structure.

## Repository

<p align="center">
  <a href="https://github.com/AbdooMK/EngCloud-Engineering-Learning-Platform">
    <strong>View EngCloud on GitHub →</strong>
  </a>
</p>
