# CreditCRM

CreditCRM is a PHP and MySQL-based credit management system with two main parts:

- a public marketing website for the product
- a subscription dashboard for logged-in users to manage credit-related tools and reports

The project is built for local development with XAMPP and uses a MariaDB/MySQL database named `creditcrmdb`.

## Features

- Public website with home, about, services, team, contact, support, terms, and policies pages
- Login and registration flow
- Role-based dashboard navigation
- Credit score tracker and credit report views
- Budget planner and credit calculator tools
- Loan eligibility and dispute report pages
- User management screens for admins
- Seeded database tables for users, contact messages, credit scores, and disputes

## Project Structure

- `Main Website/` - public-facing site pages and assets
- `Subscription Modal/` - dashboard and logged-in user tools
- `creditcrmdb.sql` - database schema and sample data

## Requirements

- XAMPP or a similar PHP + MySQL stack
- PHP 8+
- MariaDB/MySQL
- Web browser

## Setup

1. Clone or copy the project into your local web server directory.
2. Start Apache and MySQL from XAMPP.
3. Create a database named `creditcrmdb`.
4. Import `creditcrmdb.sql` into that database.
5. Make sure the project is placed inside your web root, for example:

```text
D:\xampp\htdocs\CreditCRM
```

6. Open the public site in your browser:

```text
http://localhost/CreditCRM/Main%20Website/index.php
```

7. Open the dashboard after logging in:

```text
http://localhost/CreditCRM/Subscription%20Modal/dashboard.php
```

## Default Database Details

The code currently connects to:

- host: `localhost`
- username: `root`
- password: empty
- database: `creditcrmdb`

If your local setup is different, update the `new mysqli(...)` connection values in the PHP files.

## Main Pages

- `Main Website/index.php` - public homepage
- `Main Website/login.php` - authentication
- `Main Website/register.php` - user registration
- `Main Website/contact.php` - contact form
- `Subscription Modal/dashboard.php` - main dashboard
- `Subscription Modal/view_users.php` - user list
- `Subscription Modal/credit_score_tracker.php` - credit tracking
- `Subscription Modal/dispute_report.php` - dispute management
- `Subscription Modal/budget_planner.php` - budgeting tool

## Notes

- The project uses Bootstrap and several frontend libraries for layout and animations.
- Some files are duplicated across the two sections because the public site and dashboard are intentionally separated.
- The support page includes quick deployment notes if you get stuck.

## About Me

Hi, I’m a passionate full-stack developer focused on building practical web applications that solve real business problems. I enjoy working with PHP, MySQL, and responsive UI design, and I like turning ideas into clean, user-friendly systems.

I’m especially interested in:

- web development
- database-driven applications
- dashboard design
- financial and CRM-style tools

Feel free to connect with me on GitHub and explore my projects.

## License
No license has been added yet. If you plan to share or publish the project, consider adding one.

<img width="1899" height="944" alt="CreditCRM" src="https://github.com/user-attachments/assets/9cc03db9-52ca-4d65-8228-a5c7ef2faceb" />
