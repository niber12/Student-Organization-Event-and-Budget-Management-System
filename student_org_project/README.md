# Student Organization Event and Budget Management System

This is a beginner-level Web Programming 2 term project based on the submitted project proposal.

The website uses:
- PHP for the website functions
- MySQL for storing information
- HTML for page content and forms
- CSS for simple page design
- PDO to connect PHP with MySQL

**JavaScript is not used in this project.**

## Main functions

1. Students and club executives can create accounts and log in.
2. Club executives can create an organization and submit event proposals.
3. Administrators can approve or reject event proposals.
4. Students can see approved events and register for them.
5. Club executives can see the list of students registered for an event.
6. Club executives can request a budget for an event.
7. Administrators can approve or reject budget requests.
8. Club executives can record expenses after a budget is approved.
9. Administrators can view users and approve or reject membership requests.

## Database tables

The database has the seven tables from the project proposal:

- users
- organizations
- memberships
- events
- registrations
- budgets
- expenses

## How to install with XAMPP

1. Download and install XAMPP.
2. Extract this project folder (`student_org_project`) into `C:\xampp\htdocs\`.
3. Open XAMPP Control Panel.
4. Start Apache and MySQL.
5. Open `http://localhost/phpmyadmin` in your browser.
6. Click **Import** and select the `database.sql` file from this project.
7. Click **Go** to create the database and tables.
8. Open `http://localhost/student_org_project/` in your browser.

## Database settings

Open `config.php`. The default settings are:

- Host: localhost
- Database: student_org_management
- Username: root
- Password: (leave empty for the default XAMPP setup)

Change these settings if your MySQL setup is different.

## Administrator demo account

- Email: `admin@campusconnect.test`
- Password: `Admin123!`

Students and club executives can create their own accounts using the registration page.

## Suggested project demonstration

1. Create a Club Executive account and log in.
2. Create an organization.
3. Create an event proposal.
4. Log out and log in as the administrator.
5. Approve the event.
6. Create a Student account and register for the approved event.
7. Log back in as the Club Executive and check the attendee list.
8. Submit a budget request.
9. Log in as the administrator and approve the budget.
10. Log back in as the Club Executive and add an expense.

## Project folders and files

- `config.php` - database connection
- `database.sql` - database and tables
- `index.php` - landing page
- `login.php` - login page
- `logout.php` - logout handler
- `register.php` - account registration page
- `dashboard.php` - user dashboard
- `events.php` - event list
- `event_form.php` - create and edit events
- `event.php` - event details and student registration
- `organization.php` - organization management
- `attendees.php` - event attendee list
- `budgets.php` - budget requests
- `expenses.php` - expense records
- `admin.php` - administrator functions
- `includes/` - common PHP page parts and helper functions
- `assets/style.css` - simple CSS design
