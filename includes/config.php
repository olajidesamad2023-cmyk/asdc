<?php
/**
 * Site-wide configuration.
 * Edit the DB_* values below only if your XAMPP/WAMP MySQL setup differs
 * from the defaults (root user, empty password, running on localhost).
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'asdc_digital');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'AbdulSomod Digital Concepts');
define('SITE_TAGLINE', 'Innovative Digital Solutions for Modern Businesses');
define('SITE_URL', 'http://localhost/asdc'); // change to your real domain when you deploy
define('SITE_EMAIL', 'olajidesamad2023@gmail.com');
define('SITE_PHONE', '+234 913 367 0742');
define('SITE_WHATSAPP', '2349133670742'); // digits only, with country code, no + or spaces
define('SITE_ADDRESS', 'Ibadan, Oyo State, Nigeria');

// Show PHP errors while developing locally. Set to '0' before going live on a public server.
ini_set('display_errors', '1');
error_reporting(E_ALL);
