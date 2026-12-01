MAKS Educational Academy — XAMPP setup
1. Extract the maks folder into C:\xampp\htdocs\
2. Start Apache and MySQL. Open phpMyAdmin and import schema.sql.
3. Open http://localhost/maks/ . Submit a test enquiry and check maks_academy > enquiries in phpMyAdmin.
4. The existing web app schema/API was not supplied. db.php and enquiry.php currently use a standalone enquiries table; map the insert to your actual enquiry module before deployment.
5. Replace login.php link with the real portal URL. Add verified social profile URLs in the footer (none supplied). Replace illustrative remote Unsplash photos with approved local academy/student photos; exact age and image availability not verified. Replace the area map with a verified academy pin. Add verified results, subject lists, boards, fees and teaching claims before publishing.
6. Production: configure restricted database user and environment credentials, HTTPS, secure session cookies, privacy notice/retention policy and stronger anti-spam controls. Keep schema.sql and this README outside public web root. Do not use local root credentials in production.
