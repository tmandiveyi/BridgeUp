# BridgeUp

Small tasks for small NGOs, done by students and put on record.

NGOs in Ghana post tasks of 2 to 10 hours. Students apply, do the work and upload it. When the NGO marks the task complete, the student gets a volunteer record with the hours and a code anyone can check. Built for the Web Technologies course at Ashesi University (SDG 17, with SDG 1, 4 and 8).

## Stack
PHP 8 (PDO), MySQL / MariaDB, HTML, CSS and plain JavaScript. Runs on XAMPP.

## Run it locally
1. Put this folder in `C:\xampp\htdocs\webtech_final\BridgeUp` (or anywhere under `htdocs`).
2. Copy `config/config.sample.php` to `config/config.php`. Set `base_url` to the folder path, e.g. `/webtech_final/BridgeUp`.
3. Start Apache and MySQL in XAMPP.
4. In phpMyAdmin, import `sql/schema.sql`, then `sql/seed.sql`. Re-importing `seed.sql` resets the demo data.
5. Copy `sql/sample_deliverables/*` into `uploads/deliverables/` and `sql/sample_photos/*` into `uploads/photos/` so demo downloads and profile pictures work.
6. Open http://localhost/webtech_final/BridgeUp/ and log in with an account from `docs/test-accounts.md` (password `Test1234!`).

## Folders
| Folder | What's in it |
| --- | --- |
| `auth/` | register, login, logout |
| `profile/` | profile view/edit and photo upload |
| `tasks/` | browse and search, task page with comments, create, edit, cancel, complete |
| `applications/` | apply, withdraw, NGO picks an applicant |
| `deliverables/` | upload and protected download of finished work |
| `records/` | a student's records and the public certificate / code check |
| `dashboard/` | student and NGO dashboards |
| `admin/` | NGO approvals, users, impact report |
| `includes/` | database connection, auth helpers, shared header/footer, impact metrics |
| `sql/` | schema and demo data |

## Security
- PDO prepared statements everywhere, `password_hash` / `password_verify` for passwords.
- CSRF token on every POST form; anything that changes data is POST only.
- Output escaped with `e()` (htmlspecialchars).
- Role checks (`require_role`) and ownership checks inside the SQL (e.g. `WHERE ngo_id = ?`).
- Uploads: type checked by extension and real MIME type, size limit, random file names, `uploads/` blocked by `.htaccess`, files only served through PHP after a permission check.
- Session cookie is HttpOnly and SameSite=Lax, session id is regenerated on login.
