# Changelog

## 2026-12-11: AI engine refactor and teacher signup cleanup

### AI engine
- **Accuracy fix: the API now sends the raw question to the model.** The model was trained on normal French text, but `app.py` lowercased the question and removed accents first. On 134 unseen questions this cost about 16 points (79.9% instead of 95.5%; with the keyword fallback, which is kept, about 92.5%). See `ai_engine/EVALUATION.md`.
- New `ai_engine/evaluate.py`: retrains the `train.py` recipe on a fixed, stratified 80% of `dataset.csv` and scores the other 20%, writing `ai_engine/EVALUATION.md` (accuracy, macro F1, per-theme scores, confusion matrix). The production model in `model/` is not touched.
- Text cleaning, keyword loading and the keyword fallback moved from `app.py` to `ai_engine/text_utils.py`, so other scripts (such as the evaluation) use the exact same code as the API. The API behaves the same.
- `.gitignore` now excludes `ai_engine/dataset.csv`, the training data, which was not ignored before. It also excludes the evaluation outputs (`ai_engine/eval_output/`, `ai_engine/.hf_cache/`).

### Web
- Removed `web/traitement/singup_teacher.php`. No page posted to it, and it wrote to a `demande_teacher` table that does not exist. Teacher accounts are created by the admin.

### Docs
- README rewritten: accurate feature description, author contribution, architecture diagram, evaluation results and their limits, run instructions with demo accounts.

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
  - A password still stored in plaintext (such as the seed accounts in `database/school.sql`) works once, then is replaced by a bcrypt hash.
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
- `readme.md` updated.

### Upgrading an existing install
1. Optional: copy `.env.example` to `.env`. If you change `DB_ROOT_PASSWORD` on an existing `./data` folder, also change the MySQL root password to match.
2. Rebuild: `docker-compose up -d --build`. The `ai` image downloads the CPU PyTorch once.

### Known issues
- Quiz and course creation, profile edits and quiz submissions do not carry a CSRF token yet. They do require login.
