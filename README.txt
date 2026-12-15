NIRVARAN SETU - SETUP GUIDE

REQUIREMENTS
- XAMPP (Apache + MySQL)
- A browser
- A code editor (VS Code is optional)

INSTALLATION
1. Copy the complete "nirvaran-setu" folder into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel.
3. Start Apache and MySQL.
4. Open http://localhost/phpmyadmin
5. Choose Import and import database.sql.
   This creates the nirvaran_setu database and its two tables.
6. Open http://localhost/nirvaran-setu/

OFFICER ACCOUNT
The SQL file creates this demo officer account:
   Username: officer
   Password: ChangeMe123!

Change this password before using the application beyond a local demo.
To change it, generate a new hash with PHP password_hash(), then update
the password field for this officer in phpMyAdmin. A temporary PHP file can
print the hash using: <?php echo password_hash("YourNewPassword", PASSWORD_DEFAULT); ?>
Delete that temporary file after use.

IMPORTANT
- db.php assumes the default XAMPP MySQL username "root" and blank password.
  If you set a MySQL password, update db.php.
- This is a student/demo project. Do not publish it as a real public service
  without stronger security, privacy controls, backups, HTTPS and testing.
- The default demo password hash in database.sql is a placeholder. Set your
  own password hash using the steps above before using officer login.
