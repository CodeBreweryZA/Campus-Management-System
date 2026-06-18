===========================================
PROJECT NAME: Campus Management System
===========================================

AUTHOR: Landiso Phaahla
ITS NO: 401803612
DATE: 19 May 2026

===========================================
DESCRIPTION
===========================================

This is a PHP-based campus management system that runs in the command line. It has three main modules:

1. Parking Permit Module - Issue parking permits to students, staff and visitors
2. Library Module - Manage book borrowing, returns and fine payments
3. Performance Module - Track student marks and calculate results

===========================================
FILE LOCATION
===========================================

All PHP files are saved in:
C:\xampp\htdocs\Campus_Management_System\

Files included:
- index.php
- functions.php
- parking.php
- library.php
- performance.php

===========================================
HOW TO RUN THE PROGRAM
===========================================

Step 1: Open Command Prompt (CMD)

Step 2: Navigate to the project folder:
cd C:\xampp\htdocs\Campus_Management_System

Step 3: Run the program:
php index.php

===========================================
HOW TO USE THE SYSTEM
===========================================

MAIN MENU:
- Press 1 for Parking Permit Module
- Press 2 for Library Module
- Press 3 for Performance Module
- Press 4 to Exit

PARKING MODULE:
- Press 1 to apply for a permit (Student R450, Staff R750, Visitor R100)
- Press 2 to view summary report
- Press 3 to go back

LIBRARY MODULE:
- Press 1 to add a new user
- Press 2 to borrow a book
- Press 3 to return a book (fine calculated automatically)
- Press 4 to pay a fine
- Press 5 to view user summary
- Press 6 to go back

PERFORMANCE MODULE:
- Press 1 to add a student (requires 6 marks)
- Press 2 to view performance analytics
- Press 3 to load sample data
- Press 4 to go back

===========================================
RULES AND RESTRICTIONS
===========================================

Parking Module:
- Applicants must be 18 years or older
- Maximum 100 permits can be issued

Library Module:
- Maximum fine before borrowing blocked: R200
- Book categories: Textbook (R5/day), Journal (R3/day), Reference (R10/day)

Performance Module:
- Each student requires exactly 6 marks
- Marks must be between 0 and 100
- Distinction: 75% and above
- Pass: 50% to 74%
- Fail: Below 50%

===========================================
TROUBLESHOOTING
===========================================

Problem: "php is not recognized"
Solution: Add PHP to your system PATH or use full path:
C:\xampp\php\php index.php

Problem: Session data not saving
Solution: Make sure functions.php is in the same folder

Problem: Cannot find files
Solution: Check you are in the correct directory:
dir (Windows) or ls (Mac/Linux)

===========================================
TO EXIT THE PROGRAM
===========================================

From main menu: Press 4
From any module: Select "Back to Main Menu" then press 4
Emergency exit: Press Ctrl + C

===========================================
SAMPLE DATA (Performance Module)
===========================================

When you press 3 in the Performance Module, these students load:

S001 - Landiso Phaahla: 85, 78, 92, 88, 79, 90 (Distinction)
S002 - Nkateko Ndlovu: 65, 70, 58, 72, 68, 75 (Pass)
S003 - Kagiso Molefe: 95, 88, 91, 94, 89, 96 (Distinction)
S004 - Lerato Dlamini: 42, 38, 45, 40, 35, 48 (Fail)

===========================================
END OF README
===========================================
