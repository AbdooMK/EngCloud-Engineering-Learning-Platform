\# EngCloud | Engineering Learning Platform



\*\*A centralized digital learning environment designed to organize, deliver, and manage engineering educational resources.\*\*



EngCloud is a web-based Engineering E-Learning Platform built to support university students throughout their academic journey. It brings course materials, recorded lectures, video lessons, books, summaries, previous exams, and academic announcements into one structured environment.



The platform organizes educational content around academic departments, specializations, study levels, academic years, and semesters — making it easier for students to find the resources relevant to their curriculum.



\---



\## Overview



Engineering students often rely on multiple disconnected sources to access lecture materials, recordings, academic updates, and study resources.



EngCloud addresses this challenge by providing a centralized platform where academic content is organized, accessible, and manageable through dedicated student and administrative interfaces.



The application combines a student-facing learning experience with an administrative workspace for managing educational resources and academic information.



\## Key Features



\### Student Experience



\- \*\*Multi-step Registration:\*\* A guided registration process collecting account details, department, specialization, and university information.

\- \*\*Session-Based Authentication:\*\* Login and logout functionality with protected student pages.

\- \*\*Personalized Course Catalog:\*\* Displays courses according to the student's academic department and study level.

\- \*\*Academic Year Selection:\*\* Allows students to explore course content across available academic years.

\- \*\*Semester-Based Organization:\*\* Separates courses into first-semester and second-semester sections.

\- \*\*Video Lessons:\*\* Browse lecture videos and access dedicated video playback pages.

\- \*\*Lecture Recordings:\*\* Explore recorded lecture resources.

\- \*\*Books \& Study Materials:\*\* Access downloadable course-related books and documents.

\- \*\*Lecture Summaries:\*\* Browse supplementary summaries organized by subject and academic context.

\- \*\*Previous Exams:\*\* Access downloadable past examination materials.

\- \*\*Academic News:\*\* Receive announcements relevant to the student's department and study level.

\- \*\*Report Submission:\*\* Upload PDF reports through the student submission interface.



\### Administrative Workspace



The platform also includes dedicated dashboard pages intended to support academic content administration.



\- Browse academic departments and specializations.

\- Navigate educational content by department, specialization, and study level.

\- View registered student information.

\- Browse professor records and academic assignments.

\- Publish and manage academic announcements.

\- Review student report submissions.

\- Manage and organize educational resources through the administrative area.



\---



\## Technology Stack



| Layer | Technologies |

|---|---|

| Backend | PHP |

| Database | MySQL |

| Database Access | PDO |

| Frontend | HTML5, CSS3, JavaScript |

| UI Framework | Bootstrap |

| Icons | Bootstrap Icons, Font Awesome |

| Animations | Animate.css, WOW.js |

| Local Development | Apache / XAMPP |



\### Backend \& Database



The application uses PHP for server-side request handling, session management, form processing, and dynamic page rendering.



MySQL provides relational data storage, while PDO is used to establish database connections and execute database queries. Prepared statements are used throughout several application workflows.



\### Frontend



The user interface combines HTML, custom CSS, and JavaScript with Bootstrap components and supporting libraries.



The project includes dedicated styling for its landing pages, authentication forms, course catalogs, educational resource cards, and administrative dashboards.



\---



\## Application Structure



```text

EngCloud/

│

├── assets/

│   ├── bootstrap/

│   ├── bootstrap-icons-1.10.5/

│   ├── fontawesome/

│   ├── animate/

│   └── wow/

│

├── connect/

│   └── connect.php

│

├── dashboard/

│   ├── dashboard.php

│   ├── dashboard2.php

│   ├── dashboard3.php

│   ├── dashnews.php

│   ├── rep1.php

│   └── ...

│

├── css/                  # Application stylesheets

├── js/                   # Client-side JavaScript

├── images/               # UI assets and illustrations

│

├── books/

├── videos/

├── summaries/

├── pastEXAMS/

│

├── main.php              # Public landing page

├── register.php          # Account registration

├── register2.php         # Department selection

├── stdAcc.php            # University information

├── login.php             # Authentication

├── logout.php            # Session termination

│

├── courses.php           # Course catalog

├── courses2.php          # Academic year selection

├── videos.php            # Video lessons

├── Recordings.php        # Lecture recordings

├── Books.php             # Books and documents

├── summaries.php         # Course summaries

├── Exams.php             # Previous examinations

│

├── news.php              # Academic announcements

├── subrep.php            # Student report submission

│

└── development-log.md

```



\---



\## Application Workflow



```mermaid

flowchart TD

&#x20;   A\["Public Landing Page"] --> B\["Student Registration"]

&#x20;   B --> C\["Account Information"]

&#x20;   C --> D\["Department Selection"]

&#x20;   D --> E\["University Information"]

&#x20;   E --> F\["Student Account"]

&#x20;   F --> G\["Login"]

&#x20;   G --> H\["Personalized Course Catalog"]

&#x20;   H --> I\["Select Academic Year"]

&#x20;   I --> J\["Browse Semester Courses"]

&#x20;   J --> K\["Select Course"]

&#x20;   K --> L\["Learning Resources"]

&#x20;   L --> M\["Videos"]

&#x20;   L --> N\["Recordings"]

&#x20;   L --> O\["Books \& Summaries"]

&#x20;   L --> P\["Previous Exams"]

```



The platform also provides separate administrative pages for academic content administration, announcements, student records, professor information, and report submissions.



\---



\## Getting Started



\### Prerequisites



Make sure the following components are available:



\- PHP with the PDO MySQL extension enabled.

\- MySQL or MariaDB.

\- Apache web server.

\- XAMPP or an equivalent local PHP development environment.



\### Installation



\*\*1. Clone the repository\*\*



```bash

git clone https://github.com/AbdooMK/EngCloud-Engineering-Learning-Platform.git

```



\*\*2. Move the project into your web server directory\*\*



For XAMPP, place the cloned folder inside:



```text

C:\\xampp\\htdocs\\

```



\*\*3. Configure the database\*\*



The application currently uses the following database connection configuration in `connect/connect.php`:



```php

$dsn = 'mysql:host=localhost;dbname=engcloud1';

$user = 'root';

$pass = '';

```



Create the `engcloud1` MySQL database and configure the connection credentials according to your local environment.



\*\*Important:\*\* A database schema and seed-data export are not currently included in the repository. You will need the compatible database structure and initial academic data to run the application successfully.



\*\*4. Start the application\*\*



Start Apache and MySQL from the XAMPP Control Panel, then open:



```text

http://localhost/EngCloud-Engineering-Learning-Platform/main.php

```



\---



\## Project Architecture



EngCloud currently follows a traditional PHP application structure:



\- \*\*Presentation Layer:\*\* HTML templates, CSS, JavaScript, and Bootstrap.

\- \*\*Application Layer:\*\* PHP pages handling authentication, sessions, form submissions, and business workflows.

\- \*\*Data Access Layer:\*\* PDO-based MySQL connections and SQL queries.

\- \*\*Persistence Layer:\*\* Relational MySQL tables for users, departments, specializations, courses, professors, educational materials, announcements, and submissions.



The current implementation uses server-rendered PHP pages and standard HTTP form submissions rather than a separately documented REST API.



\---



\## Development Notes



This repository represents the implementation of an engineering-focused learning platform with student-facing and administrative workflows.



The codebase is an ongoing development project. Before production deployment, several areas should receive additional attention:



\- Replace legacy MD5 password handling with PHP's `password\_hash()` and `password\_verify()`.

\- Strengthen authorization checks across all administrative routes.

\- Add server-side validation for uploaded files, including MIME type, file extension, and upload size.

\- Move database credentials into environment-based configuration.

\- Include a database schema and reproducible seed data.

\- Improve input validation and output escaping across dynamic pages.



These improvements are important for a more secure, maintainable, and production-ready application.



\---



\## Repository



\*\*GitHub:\*\* \[EngCloud – Engineering Learning Platform](https://github.com/AbdooMK/EngCloud-Engineering-Learning-Platform)





