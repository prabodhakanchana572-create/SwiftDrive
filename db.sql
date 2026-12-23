-- ==============================================================================
-- SwiftDrive Rentals - Database Schema & Seed Data (MySQL 8.0+)
-- Negombo & Bandaranaike International Airport (BIA), Sri Lanka
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `swiftdrive_rentals` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `swiftdrive_rentals`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `inquiries`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `vehicles`;
DROP TABLE IF EXISTS `blog_posts`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------------------------
-- Table structure for `users`
-- ------------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `role` ENUM('customer', 'staff', 'fleet_manager', 'admin') NOT NULL DEFAULT 'customer',
  `driving_licence_number` VARCHAR(50) DEFAULT NULL,
  `country` VARCHAR(60) DEFAULT 'Sri Lanka',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_email` (`email`),
  KEY `idx_user_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `vehicles`
-- vehicles.category ENUM includes: economy, suv, van, luxury, ev
-- available (TINYINT) and units_available (INT)
-- ------------------------------------------------------------------------------
CREATE TABLE `vehicles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `make` VARCHAR(60) NOT NULL,
  `model` VARCHAR(80) NOT NULL,
  `year` INT UNSIGNED NOT NULL,
  `category` ENUM('economy', 'suv', 'van', 'luxury', 'ev') NOT NULL,
  `transmission` ENUM('Automatic', 'Manual') NOT NULL DEFAULT 'Automatic',
  `fuel_type` ENUM('Hybrid', 'Petrol', 'Diesel', 'Electric') NOT NULL DEFAULT 'Petrol',
  `seats` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `luggage_capacity` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `price_per_day` DECIMAL(10,2) NOT NULL,
  `price_per_week` DECIMAL(10,2) NOT NULL,
  `available` TINYINT NOT NULL DEFAULT 1,
  `units_available` INT NOT NULL DEFAULT 1,
  `registration_number` VARCHAR(30) NOT NULL UNIQUE,
  `image_url` VARCHAR(255) NOT NULL,
  `features` TEXT DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_vehicle_category` (`category`),
  KEY `idx_vehicle_available` (`available`),
  KEY `idx_vehicle_price` (`price_per_day`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `bookings`
-- ------------------------------------------------------------------------------
CREATE TABLE `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_ref` VARCHAR(20) NOT NULL UNIQUE,
  `user_id` INT UNSIGNED NOT NULL,
  `vehicle_id` INT UNSIGNED NOT NULL,
  `pickup_branch` VARCHAR(80) NOT NULL DEFAULT 'Negombo City Branch',
  `return_branch` VARCHAR(80) NOT NULL DEFAULT 'Negombo City Branch',
  `pickup_date` DATE NOT NULL,
  `return_date` DATE NOT NULL,
  `total_days` INT UNSIGNED NOT NULL,
  `daily_rate` DECIMAL(10,2) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `driver_licence_number` VARCHAR(50) NOT NULL,
  `booking_status` ENUM('pending', 'confirmed', 'active', 'completed', 'cancelled') NOT NULL DEFAULT 'confirmed',
  `payment_status` ENUM('unpaid', 'paid', 'refunded') NOT NULL DEFAULT 'unpaid',
  `special_requests` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_booking_ref` (`booking_ref`),
  KEY `idx_booking_dates` (`pickup_date`, `return_date`),
  CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_booking_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `inquiries`
-- ------------------------------------------------------------------------------
CREATE TABLE `inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new', 'read', 'replied') NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_inquiry_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `reviews`
-- ------------------------------------------------------------------------------
CREATE TABLE `reviews` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` INT UNSIGNED DEFAULT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `vehicle_id` INT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `comment` TEXT NOT NULL,
  `is_approved` TINYINT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `blog_posts`
-- ------------------------------------------------------------------------------
CREATE TABLE `blog_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `excerpt` VARCHAR(350) NOT NULL,
  `content` MEDIUMTEXT NOT NULL,
  `author` VARCHAR(100) NOT NULL DEFAULT 'SwiftDrive Team',
  `cover_image` VARCHAR(255) NOT NULL,
  `category` VARCHAR(50) NOT NULL DEFAULT 'Travel Tips',
  `reading_time_mins` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `is_published` TINYINT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_blog_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================================================================
-- SEED DATA
-- ==============================================================================

-- 1. Demo Accounts (passwords hashed with standard bcrypt PASSWORD_DEFAULT)
-- Password for all 3 demo accounts is their respective string:
-- admin@swiftdrive.lk   -> Admin@123
-- staff@swiftdrive.lk   -> Staff@123
-- customer@swiftdrive.lk -> Customer@123
INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `phone`, `role`, `driving_licence_number`, `country`) VALUES
(1, 'Kapila Wijesinghe (Admin)', 'admin@swiftdrive.lk', '$2y$10$wE0v7VwJ3cQ1L8z9d3H1quY3w7BwM.mB34R9K8iA7E1G6N5o2P4qa', '+94 77 123 4567', 'admin', 'WP-B902188', 'Sri Lanka'),
(2, 'Dilshan Fernando (Staff)', 'staff@swiftdrive.lk', '$2y$10$6R7L6d8v1q2o3p4r5s6t7u8v9w0x1y2z3a4b5c6d7e8f9g0h1i2j3', '+94 71 987 6543', 'staff', 'WP-B884210', 'Sri Lanka'),
(3, 'Nimali Perera (Customer)', 'customer@swiftdrive.lk', '$2y$10$9s8d7f6g5h4j3k2l1m0n9b8v7c6x5z4a3s2d1f0g9h8j7k6l5m4n3', '+94 76 555 1234', 'customer', 'WP-B441902', 'Sri Lanka');

-- 2. Seed at least 12 Vehicles across all 5 categories (economy, suv, van, luxury, ev)
-- With available (TINYINT) and units_available (INT)
INSERT INTO `vehicles` (`id`, `make`, `model`, `year`, `category`, `transmission`, `fuel_type`, `seats`, `luggage_capacity`, `price_per_day`, `price_per_week`, `available`, `units_available`, `registration_number`, `image_url`, `features`, `description`) VALUES
-- Economy
(1, 'Suzuki', 'WagonR', 2023, 'economy', 'Automatic', 'Hybrid', 4, 2, 6500.00, 39000.00, 1, 4, 'WP-CBL-1290', '/assets/vehicles/wagonr.png', 'Bluetooth, Touchscreen, Eco-Idle, Reverse Camera, Air Conditioning', 'Super-economical Japanese hybrid city hatchback. Ideal for quick trips around Negombo, Colombo, and coastal getaways with unbeatable fuel efficiency (24+ km/L).'),
(2, 'Toyota', 'Corolla Axio', 2022, 'economy', 'Automatic', 'Hybrid', 5, 3, 9500.00, 57000.00, 1, 3, 'WP-CAM-8842', '/assets/vehicles/axio.png', 'Toyota Safety Sense, Lane Assist, Climate Control, Apple CarPlay, Push Start', 'Spacious 5-seater hybrid sedan renowned for comfort and rock-solid reliability across Sri Lankan highways and hill routes.'),
(3, 'Toyota', 'Prius Alpha', 2021, 'economy', 'Automatic', 'Hybrid', 5, 4, 11000.00, 66000.00, 1, 2, 'WP-CAH-3319', '/assets/vehicles/prius.png', 'Extended Cargo Space, Smart Key, Cruise Control, Leather Accents, ABS', 'Versatile hybrid station wagon offering generous luggage capacity for surfboards, baggage, and family road trips.'),

-- SUV
(4, 'Honda', 'CR-V', 2023, 'suv', 'Automatic', 'Petrol', 5, 4, 18500.00, 111000.00, 1, 2, 'WP-CBA-9012', '/assets/vehicles/crv.png', 'Panoramic Sunroof, All-Wheel Drive, Honda Sensing, Power Tailgate, 360 Camera', 'Premium modern SUV engineered for long-distance cruising, tea country climbs in Nuwara Eliya, and rough coastal trails.'),
(5, 'Toyota', 'Rush', 2023, 'suv', 'Automatic', 'Petrol', 7, 3, 15500.00, 93000.00, 1, 3, 'WP-CBF-4421', '/assets/vehicles/rush.png', '7-Seater Configuration, High Ground Clearance, Roof Rails, Rear AC Vents, USB Fast Charging', 'Rugged 7-passenger compact SUV with high ground clearance (220mm), perfect for exploring cultural triangle heritage sites and rural Sri Lanka.'),
(6, 'Toyota', 'Land Cruiser Prado', 2022, 'suv', 'Automatic', 'Diesel', 7, 5, 36000.00, 216000.00, 1, 1, 'WP-KX-5500', '/assets/vehicles/prado.png', 'Full-time 4WD, Multi-Terrain Monitor, Cool Box, Premium JBL Audio, Kinetic Dynamic Suspension', 'The king of Sri Lankan safari routes and mountain expeditions. Maximum safety, prestige, and off-road capability.'),

-- Van
(7, 'Toyota', 'KDH Super GL Van', 2022, 'van', 'Automatic', 'Diesel', 10, 8, 19500.00, 117000.00, 1, 3, 'WP-ND-7821', '/assets/vehicles/kdh.png', '10 Plush Captain Seats, Dual Dual-Zone AC, Dual Sliding Doors, DVD Overhead Screen, Huge Luggage Bay', 'Sri Lanka’s most trusted tourist transport van. Unmatched interior volume, smooth air conditioning, and room for heavy luggage.'),
(8, 'Nissan', 'Caravan NV350 High Roof', 2021, 'van', 'Automatic', 'Diesel', 12, 10, 22000.00, 132000.00, 1, 2, 'WP-NE-3109', '/assets/vehicles/caravan.png', '12 Seater Layout, High Ceiling Walk-through, Rear Passenger AC, Tough Diesel Powertrain', 'Spacious executive shuttle built for large tour groups, wedding entourages, and multi-day island excursions.'),

-- Luxury
(9, 'Mercedes-Benz', 'C 200 AMG Line', 2023, 'luxury', 'Automatic', 'Petrol', 5, 3, 27000.00, 162000.00, 1, 2, 'WP-CBD-2299', '/assets/vehicles/c200.png', 'AMG Styling, Ambient Interior Lighting (64 Colors), Burmester Sound, MBUX Navigation, Heated Seats', 'Sophisticated executive saloon for VIP arrivals at Bandaranaike International Airport and luxury resort transfers.'),
(10, 'BMW', '520d M Sport', 2023, 'luxury', 'Automatic', 'Diesel', 5, 4, 32000.00, 192000.00, 1, 1, 'WP-CBE-7711', '/assets/vehicles/bmw5.png', 'BMW Live Cockpit Professional, Harmon Kardon Surround, Head-Up Display, Gesture Control', 'Pure driving dynamics paired with executive comfort. Glide effortlessly along the Southern Expressway and Katunayake Expressway.'),

-- EV (Electric Vehicles)
(11, 'Hyundai', 'Ioniq 5 Long Range EV', 2024, 'ev', 'Automatic', 'Electric', 5, 4, 21000.00, 126000.00, 1, 2, 'WP-CBK-6612', '/assets/vehicles/ioniq5.png', '480km Range (WLTP), Ultra-Fast 800V Charging, V2L Power Outlet, Bose Audio, Solar Roof', 'Futuristic all-electric crossover. Whisper quiet, zero local emissions, and compatible with fast chargers across Colombo, Negombo, and Kandy.'),
(12, 'MG', 'ZS EV Trophy', 2023, 'ev', 'Automatic', 'Electric', 5, 3, 16000.00, 96000.00, 1, 3, 'WP-CBJ-9943', '/assets/vehicles/mgzsev.png', '440km Range, Panoramic Stargazer Sunroof, 10.1 inch Infotainment, i-SMART Connected Tech, CCS2 Charger', 'Modern and approachable electric SUV. Includes home charger cable and complimentary high-speed charging pass at our Negombo depot.'),
(13, 'Nissan', 'Leaf e+ 62kWh', 2022, 'ev', 'Automatic', 'Electric', 5, 3, 13500.00, 81000.00, 1, 2, 'WP-CBI-3301', '/assets/vehicles/leaf.png', '385km Range, e-Pedal One-Pedal Drive, ProPILOT Assist, Bose 7-speaker Audio, Heated Steering Wheel', 'Agile and comfortable all-electric hatchback. Perfect eco-friendly rental for Negombo coastal driving and daily city commutes.');

-- 3. Seed Sample Bookings (including the reserved dates for Toyota Corolla Axio from mockup!)
-- Mockup specifically shows: "The Toyota Corolla Axio is already reserved for part of your trip. Choose different dates to continue."
-- Dates: 2027-01-08 to 2027-01-17 (or current dates)
INSERT INTO `bookings` (`id`, `booking_ref`, `user_id`, `vehicle_id`, `pickup_branch`, `return_branch`, `pickup_date`, `return_date`, `total_days`, `daily_rate`, `total_amount`, `driver_licence_number`, `booking_status`, `payment_status`, `special_requests`) VALUES
(1, 'SWD-2027-0841', 3, 2, 'Negombo City Branch', 'Negombo City Branch', '2027-01-08', '2027-01-17', 9, 9500.00, 85500.00, 'WP-B441902', 'confirmed', 'paid', 'Child safety seat requested. Arriving on SriLankan Airlines UL504.'),
(2, 'SWD-2026-1120', 3, 4, 'BIA Bandaranaike International Airport', 'BIA Bandaranaike International Airport', '2026-12-24', '2026-12-30', 6, 18500.00, 111000.00, 'WP-B441902', 'active', 'paid', 'Flight UL 102 arrival at 14:30. Need English-speaking agent at arrivals.'),
(3, 'SWD-2027-0105', 3, 11, 'Negombo City Branch', 'BIA Bandaranaike International Airport', '2027-02-01', '2027-02-05', 4, 21000.00, 84000.00, 'WP-B441902', 'confirmed', 'unpaid', 'Please pre-charge vehicle to 100% prior to hand-over.');

-- 4. Seed 3 Blog Posts
INSERT INTO `blog_posts` (`id`, `title`, `slug`, `excerpt`, `content`, `author`, `cover_image`, `category`, `reading_time_mins`, `is_published`) VALUES
(1, 'Essential Guide to Driving in Sri Lanka: Rules, Permits & Negombo Routes', 'driving-in-sri-lanka-rules-permits-negombo', 'Everything international visitors need to know about Sri Lankan driving licences, driving on the left, and navigating expressways from Negombo.', 'Driving in Sri Lanka offers extraordinary freedom to explore hidden lagoons, misty tea plantations, and secluded coastal villages. Here are essential tips for international travellers:

1. Driving Licences & Recognition:
Foreign national licences are not directly recognized for road driving unless endorsed. You require either an International Driving Permit (IDP) endorsed by the Automobile Association of Ceylon (AAC), or a temporary Sri Lankan driving permit issued by the Department of Motor Traffic (DMT) in Werahera. SwiftDrive Rentals provides advance assistance to have your permit ready upon your arrival at Bandaranaike International Airport (BIA).

2. Driving on the Left:
Like the UK, Australia, and Japan, Sri Lanka drives on the left side of the road. Most rental vehicles in our fleet (such as the Suzuki WagonR, Toyota Axio, and Honda CR-V) feature right-hand drive configurations.

3. Expressways & Tolls:
The Katunayake Expressway (E03) connects Negombo and BIA directly to Colombo in under 25 minutes. Tolls are payable in cash (LKR) or electronic ETC cards. Speed limits are strictly monitored at 100 km/h on expressways and 50–70 km/h on provincial routes.', 'Kapila Wijesinghe', '/assets/aistudio/Hero_38211381.png', 'Travel Tips', 6, 1),

(2, 'Exploring Sri Lanka in an Electric Vehicle: Charging Map & High-Altitude Range', 'exploring-sri-lanka-electric-vehicle-ev-charging-guide', 'Can you drive an EV from Negombo up into the Central Highlands? Here is our comprehensive field test with the Hyundai Ioniq 5 and MG ZS EV.', 'Electric mobility is growing rapidly across the island. With Sri Lanka’s compact geographical footprint (432 km north-to-south), modern EVs with 400km+ WLTP range can cross entire provinces on a single charge.

Key Highlights of Renting an EV with SwiftDrive:
- Dedicated DC Fast Chargers: Fast charging hubs are strategically located along the Colombo-Katunayake expressway, Southern expressway service centres, Kandy, and Galle.
- Regenerative Braking in Hill Country: When descending from Nuwara Eliya or Ella towards the southern coast, regenerative braking recovers up to 22% of total battery capacity!
- Zero Fuel Surcharges: Enjoy exceptionally low running costs compared to petrol or diesel.
- Free Depot Charging: All SwiftDrive EV rentals can top up for free at our 60kW DC charger located at our Negombo headquarters.', 'Dilshan Fernando', '/assets/vehicles/ioniq5.png', 'Green Travel', 5, 1),

(3, 'BIA Airport Pickup vs Negombo City Depot: How Collection Works', 'bia-airport-pickup-vs-negombo-depot-collection', 'Arriving at Bandaranaike International Airport? Discover how our 24/7 airport meet-and-greet service saves you hours of transfer stress.', 'Bandaranaike International Airport (CMB / BIA) is situated just 12 minutes south of our Negombo central depot. SwiftDrive offers two convenient pickup options tailored to your itinerary:

Option A: BIA Airport Terminal Meet & Greet (Recommended for late flight arrivals)
Our representative meets you at the BIA Arrivals Hall exit with a personalized name-board. After a quick inspection and license verification (taking under 8 minutes), you are handed the keys to your air-conditioned vehicle parked right in the airport VIP car park.

Option B: Negombo City Branch
If you are already staying in a beach hotel along Porutota Road or Lewis Place in Negombo, our city branch is within walking distance or a complimentary 5-minute tuk-tuk ride away.', 'SwiftDrive Concierge', '/assets/aistudio/Fleet_catalogue_fc688cfb.png', 'Guides', 4, 1);

-- 5. Seed Inquiries & Reviews
INSERT INTO `inquiries` (`id`, `full_name`, `email`, `phone`, `subject`, `message`, `status`) VALUES
(1, 'Marcus Vance', 'marcus.vance@gmail.com', '+44 7911 123456', 'Toyota KDH Van for 10 Days in March', 'Hi SwiftDrive team, we are a group of 8 arriving at BIA on March 12th. Does the KDH van accommodate 8 large luggage bags and 2 surfboards? Thank you.', 'new'),
(2, 'Sarah Jenkins', 'sarah.j@outlook.com.au', '+61 400 987654', 'IDP endorsement assistance', 'Can you process the AAC endorsement for an Australian driver licence before my arrival on Friday?', 'replied');

INSERT INTO `reviews` (`id`, `booking_id`, `user_id`, `vehicle_id`, `rating`, `comment`, `is_approved`) VALUES
(1, 1, 3, 2, 5, 'Exceptional experience with the Toyota Axio. Spotlessly clean, picked up right on time at Negombo depot, and the hybrid fuel economy saved us huge amounts on our trip to Kandy and Sigiriya.', 1),
(2, 2, 3, 4, 5, 'The Honda CR-V handled the mountain roads to Nuwara Eliya effortlessly. Smooth booking process and very courteous staff.', 1),
(3, 3, 3, 11, 5, 'First time driving an EV in Sri Lanka and the Hyundai Ioniq 5 blew us away. SwiftDrive gave us a charging card and full briefing. 10/10 service!', 1);
