-- AbdulSomod Digital Concepts (ASDC) database schema
-- Import this file in phpMyAdmin, or run: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS asdc_digital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE asdc_digital;

-- ------------------------------------------------------------
-- Admins (dashboard users)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(120) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin login: username = admin | password = Admin@123
-- (change this password immediately after first login via the database or a future "change password" screen)
INSERT INTO admins (username, password_hash, full_name) VALUES
('admin', '$2b$12$rwuIXbLQpSSGOjjV4U/OneFhOAg5VkD0Sc80gtjMaGvnlP/8coP.a', 'Site Administrator');
-- NOTE: the hash above corresponds to the password: Admin@123

-- ------------------------------------------------------------
-- Services
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  slug VARCHAR(170) NOT NULL UNIQUE,
  icon VARCHAR(60) DEFAULT 'fa-solid fa-layer-group',
  short_desc VARCHAR(255) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  tags VARCHAR(255) DEFAULT NULL COMMENT 'comma-separated list',
  sort_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO services (title, slug, icon, short_desc, description, tags, sort_order) VALUES
('Website Development','website-development','fa-solid fa-globe','Fast, secure websites built to convert visitors into customers.','We design and build corporate websites, portfolio sites, school websites, e-commerce stores and landing pages that load fast and rank well on search engines.','Corporate Sites,E-commerce,School Sites,Landing Pages',1),
('Web Application Development','web-application-development','fa-solid fa-code','Custom systems that automate and simplify how your business runs.','From booking platforms to inventory and school management systems, we build web applications tailored to your exact workflow.','Booking Systems,Inventory,Healthcare,School Mgmt',2),
('Mobile App Development','mobile-app-development','fa-solid fa-mobile-screen-button','Native and hybrid apps that put your business in every pocket.','We build Android, iOS and hybrid business applications with clean interfaces and reliable performance.','Android,iOS,Hybrid,Business Apps',3),
('UI/UX Design','ui-ux-design','fa-solid fa-pen-ruler','Interfaces shaped by real user research, not guesswork.','Wireframes, user research and interactive prototypes that make your product intuitive from the first tap.','Wireframes,User Research,Prototypes,Modern UI',4),
('Graphic Design','graphic-design','fa-solid fa-palette','Visuals that make your brand impossible to ignore.','Logos, flyers, brochures, posters and social media graphics designed to match your brand identity.','Logos,Flyers,Brochures,Social Graphics',5),
('Branding','branding','fa-solid fa-fingerprint','A cohesive identity that customers recognize and remember.','We craft brand strategy, visual identity and full brand guidelines so your business shows up consistently everywhere.','Brand Strategy,Visual Identity,Guidelines',6),
('Software Development','software-development','fa-solid fa-desktop','Custom software engineered around how your team actually works.','Desktop applications, enterprise software and automation tools built to solve real operational problems.','Desktop Apps,Enterprise,Automation',7),
('Database Design','database-design','fa-solid fa-database','Solid data foundations that keep your systems fast and secure.','Database architecture, SQL optimization and secure data modeling for systems that scale with your business.','Architecture,SQL Optimization,Data Modeling',8),
('Digital Marketing','digital-marketing','fa-solid fa-bullhorn','Campaigns built around leads, not just likes.','Social media marketing, paid advertising and lead-generation campaigns designed for measurable ROI.','Social Media,Ads,Lead Gen',9),
('SEO','seo','fa-solid fa-magnifying-glass-chart','Ranking strategies that bring the right visitors to your site.','On-page and technical SEO, keyword research and performance optimization to improve your Google ranking.','On-Page SEO,Technical SEO,Keyword Research',10),
('Content Creation','content-creation','fa-solid fa-pen-nib','Words and stories that turn readers into customers.','Website copy, blog articles and social media content written to engage and convert your audience.','Web Copy,Blog Writing,Social Content',11),
('IT Consulting & Support','it-consulting-support','fa-solid fa-headset','Ongoing guidance and maintenance that keeps you moving forward.','Technology planning, cloud solutions, maintenance and technical support for growing businesses.','Cloud Solutions,Maintenance,Security',12);

-- ------------------------------------------------------------
-- Portfolio
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS portfolio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  slug VARCHAR(170) NOT NULL UNIQUE,
  category VARCHAR(60) NOT NULL COMMENT 'website, app, branding, graphic, software, ui',
  image_url VARCHAR(255) DEFAULT NULL,
  short_desc VARCHAR(255) DEFAULT NULL,
  challenge TEXT DEFAULT NULL,
  solution TEXT DEFAULT NULL,
  results TEXT DEFAULT NULL,
  client_name VARCHAR(150) DEFAULT NULL,
  is_featured TINYINT(1) DEFAULT 0,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO portfolio (title, slug, category, short_desc, challenge, solution, results, client_name, is_featured, sort_order) VALUES
('Greenfield Academy Website','greenfield-academy-website','website','Admissions-focused site for a growing private school.','Low online inquiries and an outdated site.','A modern website with a clear admissions funnel and mobile-first design.','Admissions inquiries doubled within one term.','Greenfield Academy',1,1),
('MarketLink Retail App','marketlink-retail-app','app','Mobile ordering app for a multi-branch retail chain.','Orders were taken manually over the phone.','Native Android and iOS ordering app with real-time order tracking.','Order turnaround improved by 35%.','MarketLink Stores',1,2),
('EcoHarvest Brand Identity','ecoharvest-brand-identity','branding','Full visual identity for an agritech startup.','No consistent brand presence for investors or customers.','Logo, brand guidelines and marketing collateral.','Investor-ready brand kit delivered in 3 weeks.','EcoHarvest',0,3),
('Sunrise Church Media Kit','sunrise-church-media-kit','graphic','Flyers, banners and social templates for weekly services.','Inconsistent, last-minute event graphics.','A reusable design template system for weekly content.','Faster, more consistent weekly production.','Sunrise Fellowship',0,4),
('StockFlow Inventory System','stockflow-inventory-system','software','Custom inventory management for a retail business.','Frequent stock errors from spreadsheet tracking.','A real-time inventory tracking system with alerts.','Stock errors reduced by 90%.','StockFlow Retail',1,5),
('CarePlus Patient Portal UI','careplus-patient-portal-ui','ui','Interface design for a healthcare booking platform.','A confusing, high-drop-off booking flow.','Research-led UI redesign of the booking journey.','Support calls dropped by 50%.','CarePlus Clinic',0,6),
('Urban Threads E-commerce','urban-threads-ecommerce','website','Full online store for a fashion retail brand.','No online sales channel for a growing brand.','A complete e-commerce store with secure checkout.','A brand new revenue channel launched.','Urban Threads',0,7),
('BookIt Appointment App','bookit-appointment-app','app','Booking app for a multi-location salon business.','An overbooked front desk and missed appointments.','A self-service booking app with reminders.','400+ weekly bookings processed automatically.','BookIt Salons',0,8);

-- ------------------------------------------------------------
-- Testimonials
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_name VARCHAR(120) NOT NULL,
  client_role VARCHAR(150) DEFAULT NULL,
  message TEXT NOT NULL,
  rating TINYINT DEFAULT 5,
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO testimonials (client_name, client_role, message, rating, sort_order) VALUES
('Funmilayo Adebayo','School Administrator','AbdulSomod Digital Concepts rebuilt our school''s website and admissions portal in weeks. Parent inquiries doubled within the first term.',5,1),
('Tunde Okafor','Retail Business Owner','Our inventory system used to be spreadsheets and guesswork. Now everything is tracked in real time and our team actually enjoys using it.',5,2),
('Chiamaka Eze','NGO Program Director','The branding and app they delivered gave our NGO a professional face that donors immediately trust. Communication throughout was excellent.',5,3),
('David Musa','Startup Founder','From consultation to launch, the process was fast and transparent. Our booking platform now handles hundreds of appointments a week without issues.',5,4);

-- ------------------------------------------------------------
-- Blog posts
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS blog_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  excerpt VARCHAR(300) DEFAULT NULL,
  content MEDIUMTEXT DEFAULT NULL,
  cover_image VARCHAR(255) DEFAULT NULL,
  author VARCHAR(100) DEFAULT 'ASDC Team',
  is_published TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO blog_posts (title, slug, excerpt, content, author) VALUES
('5 Signs Your Business Website Needs a Redesign','5-signs-your-website-needs-a-redesign','If your site is slow, hard to update, or not converting visitors, it may be time for a rebuild.','If your website takes more than three seconds to load, looks the same as it did five years ago, or simply is not bringing in enquiries, these are strong signs a redesign is overdue. A modern, fast, mobile-friendly site directly affects how much visitors trust your business and how many of them become customers. At AbdulSomod Digital Concepts, we start every redesign with a short audit of your current site''s speed, structure and conversion paths before recommending a plan.','ASDC Team'),
('Why Every Small Business Needs a Mobile App in 2026','why-every-small-business-needs-a-mobile-app','Mobile apps are no longer just for large corporations — they are becoming essential for customer retention.','Customers increasingly expect to interact with businesses from their phones — booking appointments, tracking orders or getting support without needing to call. A well-built mobile app keeps your brand in front of customers daily and reduces the friction between interest and purchase. We help small businesses scope a lean, focused first version of their app rather than trying to build everything at once.','ASDC Team'),
('SEO Basics: Getting Your Business Found on Google','seo-basics-getting-found-on-google','A practical look at the fundamentals that actually move your search ranking.','Good SEO starts with the fundamentals: fast page load times, clear page titles, mobile responsiveness and content that genuinely answers what your customers are searching for. Many businesses focus on advanced tactics before fixing these basics, which limits their results. Our SEO engagements always begin with a technical audit before any content or keyword strategy work begins.','ASDC Team');

-- ------------------------------------------------------------
-- Contact form leads
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  company VARCHAR(150) DEFAULT NULL,
  service_interested VARCHAR(150) DEFAULT NULL,
  budget VARCHAR(60) DEFAULT NULL,
  message TEXT NOT NULL,
  request_type VARCHAR(30) DEFAULT 'message' COMMENT 'message, quote, consultation',
  status VARCHAR(20) DEFAULT 'new' COMMENT 'new, read, replied',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Newsletter subscribers
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
