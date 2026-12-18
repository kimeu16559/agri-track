# AGRITRACK
## Agricultural Records Management System

### 1. Project Purpose

AgriTrack is a web-based application designed to collect, store and organize agricultural farm activity records.

The system enables farmers to digitally record activities such as planting, harvesting, irrigation, fertilizer application, pest control, land preparation and other farming operations.

All submitted records are stored in a MySQL database, allowing users to access, search, filter, update and manage agricultural information through a centralized register.

### 2. System Features

- **Farm Information:** Captures farm, farmer, location and plot details.
- **Activity Registration:** Records activity type, crop, activity date, quantity, measurement unit and additional notes.
- **Client-Side Validation:** Uses JavaScript to validate form inputs and provide a live character counter for notes.
- **Server-Side Validation:** Uses PHP to validate submitted information before processing.
- **Database Management:** Stores records in MySQL using PDO prepared statements.
- **Search Functionality:** Allows users to search records by farm name, farmer name, crop or location.
- **Activity Filtering:** Enables filtering of records according to agricultural activity type.
- **Record Management:** Allows users to open individual records, edit existing information and delete records.
- **Responsive Design:** Supports desktop and mobile screen sizes.
- **Security:** Implements CSRF token verification and output escaping to improve application security.

### 3. System Requirements

The application requires:

- PHP 8.1 or later with PDO MySQL enabled.
- MySQL 5.7 or later, or MariaDB 10.4 or later.
- Apache or another PHP-compatible web server.
- A modern web browser.

### 4. Local Installation and Setup

To run AgriTrack on a local computer:

1. Install a local PHP development environment such as XAMPP.
2. Copy the project folder into the web server document root, usually `htdocs`.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin through `http://localhost/phpmyadmin/`.
5. Import the database file located at `database/agricultural_records.sql`.
6. Copy `config.example.php` and rename the copy to `config.php`.
7. Open `config.php` and enter the correct database host, database name, username and password.
8. Open the application in a browser using:

   `http://localhost/agricultural_records_management_system/`

### 5. Hosting and Deployment

AgriTrack has been deployed online using PHP/MySQL-compatible web hosting.

The deployment process involves:

1. Creating a hosting account and MySQL database.
2. Importing the supplied SQL database structure through phpMyAdmin.
3. Configuring the application's database connection using the credentials supplied by the hosting provider.
4. Uploading the PHP files, stylesheets, JavaScript and other required assets to the hosting public directory.
5. Testing the registration form using fictional agricultural information.
6. Confirming that submitted records are successfully stored and displayed in the Farm Records register.

**Important:** Database credentials must remain private. The live `config.php` file should not be committed to GitHub.

### 6. GitHub Repository

The AgriTrack source code is maintained in an individual GitHub repository.

The repository contains the application source code, database schema, documentation and supporting assets.

**GitHub Repository:**

https://github.com/kimeu16559/agri-track

The `.gitignore` configuration excludes sensitive database configuration files. Real farmer records and database credentials should never be uploaded to the public repository.

### 7. Testing Checklist

The following tests should be conducted to verify the application's functionality:

1. Submit a valid fictional agricultural activity and confirm that it appears in `records.php`.
2. Attempt to submit the form with required fields left empty.
3. Enter a negative quantity and confirm that validation rejects it.
4. Enter a future activity date and confirm that validation rejects it.
5. Search using a farm name, farmer name, crop or location.
6. Apply the activity-type filter and verify the displayed results.
7. Open an existing record and test the editing functionality.
8. Test the record deletion functionality.
9. Access the application using a mobile-sized screen and verify its responsive layout.

### 8. Student Details

**Full Name:** Paul kimeu


**Registration Number:** ABMI/01673/2023

**Project Title:** AgriTrack – Agricultural Records Management System

**GitHub Repository:**  
https://github.com/kimeu16559/agri-track

**Live Website:**  
https://kimeumajor.infinityfree.me/?i=1

### 9. Live Website Access

The AgriTrack application is publicly accessible through the following link:

**Live Application:**  
https://kimeumajor.infinityfree.me/?i=1

**Source Code:**  
https://github.com/kimeu16559/agri-track

### 10. Conclusion

AgriTrack provides a practical digital solution for managing agricultural activity information. It simplifies the process of recording, organizing, searching and maintaining farm activity records while demonstrating the application of web development, database management, data validation and basic security principles in solving a real-world agricultural information management problem.
