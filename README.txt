BOOKNEST WEBSITE
================
Stack: PHP, MySQL, HTML, custom CSS, Bootstrap 5 utilities/components, Font Awesome icons.
Theme: warm beige, golden brown, light brown, white and black.

SETUP (Laragon)
1. Extract the BookNest folder into C:\laragon\www\
2. Start Apache and MySQL in Laragon.
3. Open http://localhost/phpmyadmin
4. Import database.sql (creates booknest_db and the users/contact_messages tables).
5. Open db.php and confirm database username/password. Default Laragon MySQL is usually root with blank password.
6. Edit BOOKNEST_PHONE, BOOKNEST_EMAIL and BOOKNEST_ADDRESS in db.php.
   The Contact page map is generated from BOOKNEST_ADDRESS. Replace it with your exact business/shop address.
7. Change MESSAGE_MANAGER_PASSWORD in db.php before using the message manager.
8. Visit http://localhost/BookNest/home.php

MESSAGE MANAGEMENT
Open http://localhost/BookNest/messages.php and enter the shared password configured in db.php.
This is a simple password gate for a local/student project, not a complete production admin system.

IMAGES & ICONS
Images use remote Unsplash image URLs. Font Awesome and Bootstrap are loaded from CDNs, so internet access is needed for those assets.
You can replace image URLs in home.php, about.php, books.php and style.css with your own images.

Note: Books are showcase/static cards, not stored in a books database table.

CREATE DATABASE IF NOT EXISTS booknest_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE booknest_db;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 email VARCHAR(160) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS contact_messages (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL,
 subject VARCHAR(200) NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
