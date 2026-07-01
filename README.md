# Fun Run Registration

A full AJAX registration system for a Fun Run event.
Frontend: HTML, CSS, JavaScript (fetch AJAX).
Backend: PHP + MySQL (PDO).

## Folder structure

```
funrun/
├── register.html        Registration form
├── participants.html    List of all registrants
├── database.sql         Run this once in phpMyAdmin to create the table
├── css/
│   └── style.css
├── js/
│   ├── register.js      AJAX POST: form -> backend
│   └── participants.js  AJAX GET: loads list on page open
└── api/
    ├── db.php           MySQL connection (PDO)
    ├── register.php     POST endpoint: validate + INSERT (transaction), returns JSON
    └── participants.php GET endpoint: SELECT all, returns JSON
```

## Setup (XAMPP)

1. Put this whole `funrun` folder inside `C:\xampp\htdocs\`.
2. Open the XAMPP Control Panel and start Apache and MySQL.
3. Go to http://localhost/phpmyadmin, open the SQL tab,
   paste the contents of `database.sql`, and run it.
4. Visit http://localhost/funrun/register.html and register someone.
5. Visit http://localhost/funrun/participants.html to see the list.

## The transaction flow

Register: register.html -> register.js collects inputs -> AJAX POST to
api/register.php -> PHP validates + INSERT into MySQL (wrapped in a real SQL
transaction) -> returns JSON {status, message, id} -> JS shows a success
message, no page reload.

List: open participants.html -> participants.js fires on load -> AJAX GET to
api/participants.php -> PHP SELECT * -> returns JSON array -> JS builds the
table rows dynamically.

## Database columns (participants table)

| Column     | Type         |
|------------|--------------|
| id         | INT (PK, AI) |
| fullname   | VARCHAR(100) |
| birthday   | DATE         |
| gender     | VARCHAR(10)  |
| email      | VARCHAR(100) |
| contact_no | VARCHAR(20)  |
