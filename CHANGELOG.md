# Changelog

## 2026-12-11: Security, Docker and cleanup update

### Security
- **Login required on protected pages.** Every admin (`dash/`), teacher and student page, and every form handler, now starts with `require_role()`. Logged-out visitors are redirected to the matching login page. Before this change, the admin dashboard could be opened, and its actions run, without logging in.
- **Output escaping.** Database and user values are printed through the new `e()` helper, so injected HTML or scripts are shown as plain text.
- **CSRF protection.** These actions now use POST forms that carry a session token, checked by `check_csrf()`:
  - admin: accept student, refuse student, add, edit and delete student or teacher;
  - teacher: delete quiz or course.

  Requests without a valid token get HTTP 403.
- **Passwords.**
  - Signup no longer runs `test_input()` on the password before hashing it. Passwords that contain `&`, `"` or `<` now work.
  - The admin edit form no longer re-hashes the stored hash. An empty password field keeps the current password.
  - Logins no longer accept plaintext passwords stored in the database. The seed accounts in `database/school.sql` are now bcrypt hashes; the passwords themselves are unchanged.
  - The session ID is regenerated after a successful login.
- **Error output.** PHP errors and database error messages are no longer displayed on pages. They go to the server log.
- **Exposed SQL dump.** `web/school.sql` was publicly downloadable at `/school.sql`. It moved to `database/school.local.sql`, which is gitignored.

### Docker
- The `web` image is built from `web/dockerfile`. PHP extensions are installed once at build time instead of on every container start.
- `database/school.sql` loads automatically on the first start, when `./data` is empty.
- `db` has a healthcheck. `web` waits until MySQL is ready.
- All services use `restart: unless-stopped`.
- The `ai` service runs under gunicorn (1 worker) and exposes `GET /health`. Its logs are unbuffered.
- `ai_engine/requirements.txt` holds only the inference dependencies and uses the CPU-only PyTorch wheel, which makes the image much smaller. Training dependencies moved to `ai_engine/requirements-train.txt`.
- The database password comes from `.env` (`DB_ROOT_PASSWORD`). `.env.example` shows the format.

### Code cleanup
- `web/config.php` is the single source of settings and reads them from environment variables. `dash/traitement/function.php` now only loads `traitement/function.php`.
- One PDO connection per request instead of one per query.
- `quiz_student3.php` uses `FLASK_API_URL` with connect and request timeouts. The `ia` hostname typo is fixed.
- Removed blank lines before `<?php` that caused "headers already sent" warnings.
- Removed unused files: `web/dash/supprimer.php`, `web/traitement/process_question.php`, `web/traitement/quiztrait1_.php`.
- `readme.md` and `CLAUDE.md` updated.

### Upgrading an existing install
1. Optional: copy `.env.example` to `.env`. If you change `DB_ROOT_PASSWORD` on an existing `./data` folder, also change the MySQL root password to match.
2. Rebuild: `docker-compose up -d --build`. The `ai` image downloads the CPU PyTorch once.
3. Any account whose password is still stored in plaintext can no longer log in. Reset it from the admin dashboard, or re-import `database/school.sql`.

### Known issues
- Quiz and course creation, profile edits and quiz submissions do not carry a CSRF token yet. They do require login.
- `traitement/singup_teacher.php` inserts into `demande_teacher`, a table missing from `database/school.sql`.
