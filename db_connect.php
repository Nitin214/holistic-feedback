<?php
// XAMPP Default MySQL Database Configurations
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "faculty_feedback_db";

// 1. Establish connection to MySQL server (handling PHP 8.1+ exceptions)
try {
    @mysqli_report(MYSQLI_REPORT_OFF);
    $conn = new mysqli($servername, $username, $password);
    if ($conn->connect_error) {
        die(json_encode([
            "status" => "error",
            "message" => "Database Server Connection Failed: " . $conn->connect_error
        ]));
    }
} catch (Throwable $e) {
    die(json_encode([
        "status" => "error",
        "message" => "Database Connection Exception: " . $e->getMessage()
    ]));
}

// 2. Create database if it does not exist
$sql_create_db = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$conn->query($sql_create_db)) {
    die(json_encode([
        "status" => "error",
        "message" => "Error creating database: " . $conn->error
    ]));
}

// 3. Select the database
if (!$conn->select_db($dbname)) {
    die(json_encode([
        "status" => "error",
        "message" => "Database selection failed: " . $conn->error
    ]));
}

// Auto-revert: Drop table if it contains the Class 9/10 checklist schema (missing self_study)
$table_exists = $conn->query("SHOW TABLES LIKE 'student_holistic_responses'");
if ($table_exists && $table_exists->num_rows > 0) {
    $check_old = $conn->query("SHOW COLUMNS FROM `student_holistic_responses` LIKE 'self_study'");
    if ($check_old && $check_old->num_rows === 0) {
        $conn->query("DROP TABLE IF EXISTS `student_holistic_responses`");
    }
}

// 4. Create student_holistic_responses table if it does not exist
$sql_create_responses = "CREATE TABLE IF NOT EXISTS `student_holistic_responses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_name` VARCHAR(100) NOT NULL,
    `class` VARCHAR(50) NOT NULL,
    `section` VARCHAR(100) NOT NULL,
    `hostel_border` VARCHAR(20) NOT NULL,
    `self_study` VARCHAR(50) NOT NULL,
    `homework_regular` VARCHAR(50) NOT NULL,
    `improvement_subjects` TEXT NOT NULL,
    `morning_assembly_participation` VARCHAR(5) NOT NULL,
    `morning_assembly_topic` VARCHAR(255) NULL,
    `morning_assembly_date` VARCHAR(100) NULL,
    `chronosphere_visit` VARCHAR(5) NOT NULL,
    `chronosphere_courses` TEXT NULL,
    `sports_regular` VARCHAR(5) NOT NULL,
    `sports_names` VARCHAR(255) NULL,
    `brain_booster_sessions` VARCHAR(50) NULL,
    `zenith_participation` VARCHAR(5) NOT NULL,
    `zenith_role` VARCHAR(255) NULL,
    `astra_nexus` VARCHAR(5) NOT NULL,
    `astra_nexus_activity` VARCHAR(255) NULL,
    `darbar_sessions` VARCHAR(50) NULL,
    `workshops_attended` VARCHAR(50) NULL,
    `workshops_topics` TEXT NULL,
    `mcu_participation` VARCHAR(5) NOT NULL,
    `mcu_event_name` VARCHAR(255) NULL,
    `mvmun_participation` VARCHAR(5) NOT NULL,
    `mvmun_committee` VARCHAR(255) NULL,
    `other_activity` VARCHAR(5) NOT NULL,
    `other_activity_mention` TEXT NULL,
    `leadership_roles` TEXT NULL,
    `discipline_rules` VARCHAR(50) NOT NULL,
    `discipline_uniform` VARCHAR(50) NOT NULL,
    `discipline_respect` VARCHAR(50) NOT NULL,
    `personal_growth` TEXT NULL,
    `goal_academic` TEXT NULL,
    `goal_personal` TEXT NULL,
    `goal_competitive` TEXT NULL,
    `message_parents` TEXT NULL,
    `student_declaration` VARCHAR(5) NOT NULL,
    `declaration_name` VARCHAR(100) NOT NULL,
    `declaration_date` DATE NOT NULL,
    `device_token` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

if (!$conn->query($sql_create_responses)) {
    die(json_encode([
        "status" => "error",
        "message" => "Error creating student_holistic_responses table: " . $conn->error
    ]));
}

// 5. Migrate Database: Add stream column if not exists
$check_column = $conn->query("SHOW COLUMNS FROM `student_holistic_responses` LIKE 'stream'");
if ($check_column && $check_column->num_rows == 0) {
    $conn->query("ALTER TABLE `student_holistic_responses` ADD `stream` VARCHAR(50) NULL AFTER `class`");
}

return $conn;
?>
