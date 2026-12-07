# MIST Reader's Club (DBMS Project)

A full-stack library, membership, event, and finance management web application for **MIST Reader's Club**, built with **PHP 8**, **HTML/CSS/Bootstrap 5**, and **SQLite (PDO)** (migrated from the original Oracle 11g academic implementation).

## Features

- **Public Portal**: Clean landing page with image carousel, club overview (`About.php`), executive panel (`panel_member.php`), event gallery (`Gallery.php`), campus contact (`Contact.php`), and events schedule (`Event.php`).
- **Registrations**: Member registration (`Member Reg.php`), Event Participant registration (`Participate Reg.php`), and Volunteer registration (`Volunteer Reg.php`).
- **Student Portal**:
  - Sign in (`Student.php`), view profile, borrowed books, and overdue fines (`student_profile.php`).
  - Browse available books and submit one-click issue requests (`available_books_stuend.php`).
- **Admin Portal**:
  - Sign in (`Admin.php`), add books (`Books.php`), browse available inventory (`admin_book_inventory.php`).
  - View issued books, calculate overdue fines (5 BDT/day), approve pending requests, grant issues, and mark books returned (`Admin_Book_status.php`).
  - Track club funds & remaining balance (`View_fund.php`, `fund_entry.php`) and analyze monthly or event expenses (`Monthly_Expense.php`, `Event_expense.php`, `Expense_entry_form.php`).

## Demo Accounts

- **Admin**: Username `Sowmik21` / Password `1234`
- **Student**: Username `Tahsin1` / Password `TahsinCivil`

## How to Run Locally

### Option 1: PHP Built-in Server (Fastest)

Requires **PHP 8.0+** with `pdo_sqlite` enabled (included in standard PHP / XAMPP):

```bash
git clone https://github.com/SiddiquiMN/MIST_READER-S_CLUB_DBMS_project.git
cd MIST_READER-S_CLUB_DBMS_project
php -S localhost:8000
```

Open `http://localhost:8000/index.php` in your browser.
*(On XAMPP Windows, if your default PHP doesn't have `pdo_sqlite` enabled in `php.ini`, run `C:\xampp\php\php.exe -S localhost:8000`.)*

### Option 2: XAMPP Apache

1. Place or clone the project inside `C:\xampp\htdocs\MIST_READER-S_CLUB_DBMS_project`.
2. Start **Apache** from the XAMPP Control Panel (no Oracle or MySQL service required).
3. Open `http://localhost/MIST_READER-S_CLUB_DBMS_project/index.php`.

### Option 3: Docker

```bash
docker build -t mist-readers-club .
docker run -p 8080:80 mist-readers-club
```

Open `http://localhost:8080/index.php`.

> **Database Auto-Setup:** The SQLite database (`database/mrc.sqlite`) is automatically created and seeded from `database/init.sql` on the very first request.

## Live Deployment (Free / Zero-Config)

1. Push the repository to GitHub.
2. On **Render.com** (or **Koyeb** / **Railway** / **Fly.io**):
   - Create a **New Web Service** connected to `SiddiquiMN/MIST_READER-S_CLUB_DBMS_project`.
   - Select **Docker** as the runtime/environment (uses `Dockerfile` and `$PORT` automatically).
   - Deploy and copy your live URL!

*(Original Oracle 11g SQL scripts and ER/schema diagrams are preserved in `Backend Docs/`.)*
