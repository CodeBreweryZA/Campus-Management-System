# Campus Management System

PHP-based academic management platform for student grades, library, parking, and performance tracking.

## Original Structure (Flat)

```
campus_management/
  index.php          Main menu / navigation
  parking.php        Parking Permit Module
  library.php        Library Borrowing & Fine Module
  performance.php    Student Performance Module
  functions.php      Shared utility functions
  README.txt         User guide
```

The original codebase used a flat file structure with procedural PHP, inline CSS/styling, and a single `functions.php` for all shared logic. All business logic, HTML, and CSS lived in single monolithic files.

## Enhanced Structure (Modular)

```
campus-management-system/
  config/
    app.php                     Application configuration & constants
  public/
    index.php                   Dashboard entry point
    library.php                 Library module UI
    parking.php                 Parking module UI
    performance.php             Performance module UI
    css/
      style.css                 Modern responsive stylesheet
    .htaccess                   URL rewriting rules
  src/
    helpers.php                 Shared utility functions
    Library/
      LibraryManager.php        OOP Library management class
    Parking/
      ParkingManager.php        OOP Parking permit management class
    Performance/
      PerformanceAnalytics.php  OOP Performance analytics class
  assets/                       Static assets directory
  .gitignore                    Git ignore rules
  .htaccess                     Root rewrite rules
  README.md                     Documentation
```

The enhanced codebase follows a modular architecture with separation of concerns:
- **OOP Design** — Business logic encapsulated in dedicated classes with clear responsibilities
- **Centralized Configuration** — All constants and settings in `config/app.php`
- **Modern UI** — Responsive CSS with card-based layout, gradient backgrounds, and hover effects
- **Separation of Concerns** — Presentation (public/) separated from business logic (src/)

## Features

### 1. Grade Management
- Validate and process student marks (0-100 range)
- Calculate individual student averages
- Grading scale: Distinction (>=75%), Pass (50-74%), Fail (<50%)
- Class-wide statistics (highest, lowest, class average)
- Top-performing student identification

### 2. Library System
- User registration and management
- Book borrowing with due date tracking
- Book return processing with automatic late fine calculation
- Daily fine rates: Textbooks R5, Journals R3, Reference R10
- Borrowing blocked when outstanding fines exceed R200
- Per-user book borrowing history

### 3. Parking Management
- Multi-applicant permit application (up to 5 at once)
- Age validation (minimum 18 years)
- Permit types: Student R450, Staff R750, Visitor R100
- Capacity limit: 100 permits maximum
- Sales summary with revenue tracking by permit type
- Complete permit issuance log

### 4. Performance Tracking
- Individual student mark analysis
- Automated grade classification
- Class-wide performance statistics
- Top performer recognition

## Setup Instructions

### Requirements
- XAMPP (or any Apache + PHP 7.4+ stack)
- Web browser

### Installation
1. Install XAMPP and start the Apache server
2. Copy the `campus-management-system` folder to `C:\xampp\htdocs\`
3. Open a browser and navigate to `http://localhost/campus-management-system/public/`
4. Use the main menu to access each module

> **Note:** All data is stored in PHP sessions and resets when the browser closes. No database is required.

## Version
**2.0.0** — Enhanced modular architecture with OOP design  
Originally developed for Internet Programming 621 Assignment (Version 1.0)
