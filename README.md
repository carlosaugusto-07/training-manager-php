# Training Manager (PHP + MySQL)

A web application to manage **training sessions** and **sports modalities**, with registration and login for users, athletes and administrators. Third-term Web Development project.

## Tech stack

PHP (PDO), MySQL, HTML.

## Features

- Registration and login for users, athletes and administrators.
- Passwords handled with `password_hash` / `password_verify`.
- Queries use **prepared statements** (protection against SQL injection).
- CRUD for **training sessions** (title, modality, location, time) and **modalities**.
- Separate dashboards for user, athlete and administrator.
- Account deletion.

## Getting started

1. Install **XAMPP** (Apache + MySQL + PHP).
2. Copy the `projeto/` folder to `htdocs/`.
3. Create the database by running the contents of `database.sql` (in phpMyAdmin or from the terminal).
4. Copy `db.example.php` to `db.php` and fill in your connection details.
5. Open `http://localhost/projeto/`.

## Database structure

`users`, `adm`, `atleta`, `modalidades` and `treinos` (script in `database.sql`).

## Known issues and planned improvements

This project was built for learning and has flaws that I am documenting on purpose:

- [x] **Authentication (fixed):** the username used to be stored in the session *before* the password was checked, which allowed access to protected pages without a valid login. The session is now created only after `password_verify`, using `session_regenerate_id`.
- [ ] Role-based access control: any logged-in user can currently see the training and modality pages.
- [ ] Hard-coded administrator access code in the source. Replace it with roles stored in the database.
- [x] Fixed a syntax error in `novoTreino.php` that stopped the "new training" page from opening. The modality list now comes from a simple database query.
- [ ] The edit-training screen has hard-coded modalities (Football, Swimming...); load them from the database.
- [ ] Admin dashboard pages not yet implemented: manage users, reports and settings.
- [ ] Protect forms against CSRF and escape output against XSS.
- [x] The password and its hash are no longer stored in the session.

## Author

**Carlos Augusto Lima da Silva** — [github.com/carlosaugusto-07](https://github.com/carlosaugusto-07)
