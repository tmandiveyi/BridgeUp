# BridgeUp

BridgeUp connects NGOs in Ghana with university students for short, scoped volunteer tasks (2 to 10 hours) and verified volunteer records. Built as a Web Technologies course project at Ashesi University.

## Local setup

1. Clone this repository into your XAMPP `htdocs` folder (for example `C:\xampp\htdocs\bridgeup`).
2. Copy `config/config.sample.php` to `config/config.php` and update the database credentials or `base_url` if needed.
3. Start Apache and MySQL in the XAMPP Control Panel, then open phpMyAdmin and import `sql/schema.sql` followed by `sql/seed.sql`.
4. Open `http://localhost/bridgeup` in your browser (see `docs/test-accounts.md` for seeded test accounts).
