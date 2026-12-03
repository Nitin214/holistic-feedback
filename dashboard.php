<?php
// Start Session to manage Admin Auth
session_start();

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database Connection
$conn = require_once 'db_connect.php';

// Passcode Configuration
$admin_passcode = "ChronoNP@123";

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION['admin_auth'] = false;
    session_destroy();
    header("Location: dashboard.php");
    exit;
}

// Handle Passcode Login
$auth_error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_passcode'])) {
    if ($_POST['login_passcode'] === $admin_passcode) {
        $_SESSION['admin_auth'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $auth_error = "Invalid passcode. Please try again.";
    }
}

// Handle Delete Action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true) {
    $delete_id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM `student_holistic_responses` WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit;
}

// ----------------------------------------------------
// DUMMY DATA SEEDING (If table is empty, seed dummy records for immediate use)
// ----------------------------------------------------
$check_empty = $conn->query("SELECT COUNT(*) as count FROM `student_holistic_responses`");
$empty_row = $check_empty->fetch_assoc();
if ($empty_row['count'] == 0) {
    $dummy_records = [
        [
            'student_name' => 'Aryan Sharma', 'class' => 'Class 11', 'section' => '11TH MATH - META', 'hostel_border' => 'Hostel',
            'self_study' => '2–4 hours', 'homework_regular' => 'Always', 'improvement_subjects' => json_encode(['Physics', 'Chemistry']),
            'morning_assembly_participation' => 'Yes', 'morning_assembly_topic' => 'Importance of AI in Education', 'morning_assembly_date' => '2026-07-02',
            'chronosphere_visit' => 'Yes', 'chronosphere_courses' => json_encode(['Python', 'AI & Machine Learning', 'Robotics']),
            'sports_regular' => 'Yes', 'sports_names' => 'Basketball, Football', 'brain_booster_sessions' => '5',
            'zenith_participation' => 'Yes', 'zenith_role' => 'Speaker & Moderator', 'astra_nexus' => 'No', 'astra_nexus_activity' => '',
            'darbar_sessions' => '4', 'workshops_attended' => '2', 'workshops_topics' => 'Robotic Kinematics, Python Basics',
            'mcu_participation' => 'Yes', 'mcu_event_name' => 'RoboFest 2026', 'mvmun_participation' => 'No', 'mvmun_committee' => '',
            'other_activity' => 'Yes', 'other_activity_mention' => 'Science Exhibition Volunteer',
            'leadership_roles' => json_encode(['Discipline Committee', 'Team Leader']),
            'discipline_rules' => 'Strongly Agree', 'discipline_uniform' => 'Agree', 'discipline_respect' => 'Strongly Agree',
            'personal_growth' => json_encode(['Confidence', 'Leadership', 'Problem Solving']),
            'goal_academic' => 'To score above 95% in terminal exams.', 'goal_personal' => 'Improve daily morning schedule.', 'goal_competitive' => 'Crack JEE Advanced with a good rank.',
            'message_parents' => 'I am working hard and trying my best in academics.', 'student_declaration' => 'Yes',
            'declaration_name' => 'Aryan Sharma', 'declaration_date' => '2026-07-13', 'device_token' => 'dev_mock_1'
        ],
        [
            'student_name' => 'Sneha Patel', 'class' => 'Class 12', 'section' => '12TH BIO - STAR', 'hostel_border' => 'Day Boarder',
            'self_study' => 'More than 4 hours', 'homework_regular' => 'Always', 'improvement_subjects' => json_encode(['Physics', 'Biology']),
            'morning_assembly_participation' => 'Yes', 'morning_assembly_topic' => 'Mental Health & Wellness', 'morning_assembly_date' => '2026-06-25',
            'chronosphere_visit' => 'Yes', 'chronosphere_courses' => json_encode(['Graphic Designing', 'Video Editing']),
            'sports_regular' => 'No', 'sports_names' => '', 'brain_booster_sessions' => '6',
            'zenith_participation' => 'No', 'zenith_role' => '', 'astra_nexus' => 'Yes', 'astra_nexus_activity' => 'Art Showcase',
            'darbar_sessions' => '5', 'workshops_attended' => '3', 'workshops_topics' => 'Time Management, Creative Writing',
            'mcu_participation' => 'No', 'mcu_event_name' => '', 'mvmun_participation' => 'Yes', 'mvmun_committee' => 'UNHRC - Delegate of India',
            'other_activity' => 'No', 'other_activity_mention' => '',
            'leadership_roles' => json_encode(['Class Monitor', 'Event Volunteer']),
            'discipline_rules' => 'Strongly Agree', 'discipline_uniform' => 'Strongly Agree', 'discipline_respect' => 'Strongly Agree',
            'personal_growth' => json_encode(['Communication', 'Creativity', 'Critical Thinking']),
            'goal_academic' => 'Top the Biology stream in class 12.', 'goal_personal' => 'Manage stress during prep.', 'goal_competitive' => 'Clear NEET in first attempt.',
            'message_parents' => 'Thank you for supporting my career choices.', 'student_declaration' => 'Yes',
            'declaration_name' => 'Sneha Patel', 'declaration_date' => '2026-07-12', 'device_token' => 'dev_mock_2'
        ],
        [
            'student_name' => 'Rahul Verma', 'class' => 'Class 11', 'section' => '11TH MATH - NVIDIA', 'hostel_border' => 'Hostel',
            'self_study' => '1–2 hours', 'homework_regular' => 'Mostly', 'improvement_subjects' => json_encode(['Mathematics']),
            'morning_assembly_participation' => 'No', 'morning_assembly_topic' => '', 'morning_assembly_date' => '',
            'chronosphere_visit' => 'Yes', 'chronosphere_courses' => json_encode(['Web Development', 'Coding Fundamentals']),
            'sports_regular' => 'Yes', 'sports_names' => 'Cricket', 'brain_booster_sessions' => '3',
            'zenith_participation' => 'No', 'zenith_role' => '', 'astra_nexus' => 'No', 'astra_nexus_activity' => '',
            'darbar_sessions' => '2', 'workshops_attended' => '1', 'workshops_topics' => 'Web Design Intro',
            'mcu_participation' => 'No', 'mcu_event_name' => '', 'mvmun_participation' => 'No', 'mvmun_committee' => '',
            'other_activity' => 'No', 'other_activity_mention' => '',
            'leadership_roles' => json_encode(['Sports Captain']),
            'discipline_rules' => 'Agree', 'discipline_uniform' => 'Sometimes', 'discipline_respect' => 'Agree',
            'personal_growth' => json_encode(['Teamwork', 'Time Management']),
            'goal_academic' => 'To improve in Math calculus.', 'goal_personal' => 'To read one self-help book monthly.', 'goal_competitive' => 'Improve JEE mains marks.',
            'message_parents' => 'I will improve my focus and scores in mathematics.', 'student_declaration' => 'Yes',
            'declaration_name' => 'Rahul Verma', 'declaration_date' => '2026-07-13', 'device_token' => 'dev_mock_3'
        ],
        [
            'student_name' => 'Ananya Mishra', 'class' => 'Class 12', 'section' => '12TH COMMERCE - GROW', 'hostel_border' => 'Day Boarder',
            'self_study' => '2–4 hours', 'homework_regular' => 'Mostly', 'improvement_subjects' => json_encode(['Mathematics']),
            'morning_assembly_participation' => 'Yes', 'morning_assembly_topic' => 'Financial Literacy', 'morning_assembly_date' => '2026-07-05',
            'chronosphere_visit' => 'No', 'chronosphere_courses' => json_encode([]),
            'sports_regular' => 'Yes', 'sports_names' => 'Badminton', 'brain_booster_sessions' => '4',
            'zenith_participation' => 'Yes', 'zenith_role' => 'Organizer', 'astra_nexus' => 'No', 'astra_nexus_activity' => '',
            'darbar_sessions' => '3', 'workshops_attended' => '2', 'workshops_topics' => 'Stock Market Basics, Budgeting',
            'mcu_participation' => 'No', 'mcu_event_name' => '', 'mvmun_participation' => 'No', 'mvmun_committee' => '',
            'other_activity' => 'Yes', 'other_activity_mention' => 'Drama Club Performance',
            'leadership_roles' => json_encode(['Event Volunteer', 'Club Member']),
            'discipline_rules' => 'Strongly Agree', 'discipline_uniform' => 'Agree', 'discipline_respect' => 'Strongly Agree',
            'personal_growth' => json_encode(['Public Speaking', 'Confidence', 'Teamwork']),
            'goal_academic' => 'Excel in Accountancy and Business Studies.', 'goal_personal' => 'Enhance public speaking skills.', 'goal_competitive' => 'Target CUET for Delhi University.',
            'message_parents' => 'I want to pursue commerce at a top college.', 'student_declaration' => 'Yes',
            'declaration_name' => 'Ananya Mishra', 'declaration_date' => '2026-07-11', 'device_token' => 'dev_mock_4'
        ]
    ];

    $sql_seed = "INSERT INTO `student_holistic_responses` (
        `student_name`, `class`, `section`, `hostel_border`,
        `self_study`, `homework_regular`, `improvement_subjects`,
        `morning_assembly_participation`, `morning_assembly_topic`, `morning_assembly_date`,
        `chronosphere_visit`, `chronosphere_courses`,
        `sports_regular`, `sports_names`,
        `brain_booster_sessions`,
        `zenith_participation`, `zenith_role`,
        `astra_nexus`, `astra_nexus_activity`,
        `darbar_sessions`, `workshops_attended`, `workshops_topics`,
        `mcu_participation`, `mcu_event_name`,
        `mvmun_participation`, `mvmun_committee`,
        `other_activity`, `other_activity_mention`,
        `leadership_roles`,
        `discipline_rules`, `discipline_uniform`, `discipline_respect`,
        `personal_growth`,
        `goal_academic`, `goal_personal`, `goal_competitive`,
        `message_parents`,
        `student_declaration`, `declaration_name`, `declaration_date`,
        `device_token`
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $seed_stmt = $conn->prepare($sql_seed);
    if ($seed_stmt) {
        foreach ($dummy_records as $rec) {
            $seed_stmt->bind_param(
                "sssssssssssssssssssssssssssssssssssssssss",
                $rec['student_name'], $rec['class'], $rec['section'], $rec['hostel_border'],
                $rec['self_study'], $rec['homework_regular'], $rec['improvement_subjects'],
                $rec['morning_assembly_participation'], $rec['morning_assembly_topic'], $rec['morning_assembly_date'],
                $rec['chronosphere_visit'], $rec['chronosphere_courses'],
                $rec['sports_regular'], $rec['sports_names'],
                $rec['brain_booster_sessions'],
                $rec['zenith_participation'], $rec['zenith_role'],
                $rec['astra_nexus'], $rec['astra_nexus_activity'],
                $rec['darbar_sessions'], $rec['workshops_attended'], $rec['workshops_topics'],
                $rec['mcu_participation'], $rec['mcu_event_name'],
                $rec['mvmun_participation'], $rec['mvmun_committee'],
                $rec['other_activity'], $rec['other_activity_mention'],
                $rec['leadership_roles'],
                $rec['discipline_rules'], $rec['discipline_uniform'], $rec['discipline_respect'],
                $rec['personal_growth'],
                $rec['goal_academic'], $rec['goal_personal'], $rec['goal_competitive'],
                $rec['message_parents'],
                $rec['student_declaration'], $rec['declaration_name'], $rec['declaration_date'],
                $rec['device_token']
            );
            $seed_stmt->execute();
        }
        $seed_stmt->close();
    }
}

// ----------------------------------------------------
// HANDLER: Excel Export (Multi-Sheet)
// ----------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] === 'export' && isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true) {
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename=student_holistic_export_' . date('Ymd_His') . '.xls');
    header('Cache-Control: max-age=0');

    $class_filter = isset($_GET['class_filter']) ? $_GET['class_filter'] : '';
    $section_filter = isset($_GET['section_filter']) ? $_GET['section_filter'] : '';
    $boarding_filter = isset($_GET['boarding_filter']) ? $_GET['boarding_filter'] : '';

    $clauses = [];
    if (!empty($class_filter)) {
        $clauses[] = "class = '" . $conn->real_escape_string($class_filter) . "'";
    }
    if (!empty($section_filter)) {
        $clauses[] = "section = '" . $conn->real_escape_string($section_filter) . "'";
    }
    if (!empty($boarding_filter)) {
        $clauses[] = "hostel_border = '" . $conn->real_escape_string($boarding_filter) . "'";
    }

    $where_sql = "";
    if (count($clauses) > 0) {
        $where_sql = " WHERE " . implode(" AND ", $clauses);
    }

    // Output XML spreadsheet header
    echo '<?xml version="1.0" encoding="utf-8"?>' . "\n";
    echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
    ?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
  <Author>MVA Student holistic System</Author>
  <Created><?php echo date('Y-m-d\TH:i:s\Z'); ?></Created>
 </DocumentProperties>
 <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
   <Alignment ss:Vertical="Bottom"/>
   <Borders/>
   <Font ss:FontName="Calibri" x:Family="Swiss" ss:Size="11" ss:Color="#000000"/>
   <Interior/>
   <NumberFormat/>
   <Protection/>
  </Style>
  <Style ss:ID="Header">
   <Font ss:FontName="Calibri" x:Family="Swiss" ss:Size="11" ss:Color="#FFFFFF" ss:Bold="1"/>
   <Interior ss:Color="#0284C7" ss:Pattern="Solid"/>
  </Style>
 </Styles>
    <?php
    // Sheets list
    $sheets = ['Class 9', 'Class 10', 'Class 11', 'Class 12'];
    foreach ($sheets as $sh) {
        $sh_clauses = $clauses;
        $sh_clauses[] = "class = '" . $conn->real_escape_string($sh) . "'";
        $sh_where = " WHERE " . implode(" AND ", $sh_clauses);
        
        echo '<Worksheet ss:Name="' . $sh . '">' . "\n";
        echo '<Table>' . "\n";
        
        // Header Row
        echo '<Row ss:StyleID="Header">' . "\n";
        echo '<Cell><Data ss:Type="String">ID</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Student Name</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Class</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Stream</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Section</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Hostel/Day Boarder</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Self Study Hours</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Homework Regularity</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Improvement Subjects</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Assembly Participation</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Assembly Topic</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Assembly Date</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Chronosphere Visit</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Chronosphere Courses</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Sports Regular</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Sports Name</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Brain Booster attended</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Zenith Member</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Zenith Role</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Astra Nexus</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Astra Activity</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Darbar Sessions</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Workshops Attended</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Workshops Topics</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">MCU Participation</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">MCU Event</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">MVMUN Participation</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">MVMUN Committee</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Other Activities</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Other Details</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Leadership Roles</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Follow Rules</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Proper Uniform</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Respect Others</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Personal Growth</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Academic Goal</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Personal Goal</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Competitive Goal</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Parent Message</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Submission Date</Data></Cell>' . "\n";
        echo '</Row>' . "\n";

        $query = $conn->query("SELECT * FROM `student_holistic_responses`" . $sh_where . " ORDER BY created_at DESC");
        if ($query) {
            while ($row = $query->fetch_assoc()) {
                $subj = implode(', ', json_decode($row['improvement_subjects'] ?? '[]', true));
                $courses = implode(', ', json_decode($row['chronosphere_courses'] ?? '[]', true));
                $roles = implode(', ', json_decode($row['leadership_roles'] ?? '[]', true));
                $growth = implode(', ', json_decode($row['personal_growth'] ?? '[]', true));

                echo '<Row>' . "\n";
                echo '<Cell><Data ss:Type="Number">' . (int)$row['id'] . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['student_name'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['class'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)($row['stream'] ?? ''), ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['section'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['hostel_border'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['self_study'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['homework_regular'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars($subj, ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['morning_assembly_participation'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['morning_assembly_topic'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['morning_assembly_date'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['chronosphere_visit'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars($courses, ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['sports_regular'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['sports_names'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['brain_booster_sessions'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['zenith_participation'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['zenith_role'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['astra_nexus'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['astra_nexus_activity'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['darbar_sessions'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['workshops_attended'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['workshops_topics'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['mcu_participation'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['mcu_event_name'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['mvmun_participation'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['mvmun_committee'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['other_activity'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['other_activity_mention'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars($roles, ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['discipline_rules'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['discipline_uniform'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['discipline_respect'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars($growth, ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['goal_academic'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['goal_personal'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['goal_competitive'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['message_parents'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['created_at'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '</Row>' . "\n";
            }
        }
        echo '</Table>' . "\n";
        echo '</Worksheet>' . "\n";
    }
    echo '</Workbook>' . "\n";
    exit;
}

// Read Dashboard Filter Preferences
$class_filter = isset($_GET['class_filter']) ? $_GET['class_filter'] : '';
$section_filter = isset($_GET['section_filter']) ? $_GET['section_filter'] : '';
$boarding_filter = isset($_GET['boarding_filter']) ? $_GET['boarding_filter'] : '';

$clauses = [];
if (!empty($class_filter)) {
    $clauses[] = "class = '" . $conn->real_escape_string($class_filter) . "'";
}
if (!empty($section_filter)) {
    $clauses[] = "section = '" . $conn->real_escape_string($section_filter) . "'";
}
if (!empty($boarding_filter)) {
    $clauses[] = "hostel_border = '" . $conn->real_escape_string($boarding_filter) . "'";
}

$where_sql = "";
if (count($clauses) > 0) {
    $where_sql = " WHERE " . implode(" AND ", $clauses);
}

// ----------------------------------------------------
// FETCH METRICS & DATA VISUALIZATIONS
// ----------------------------------------------------
// Total submissions
$total_sub = 0;
$res = $conn->query("SELECT COUNT(*) as count FROM `student_holistic_responses`" . $where_sql);
if ($res) {
    $r = $res->fetch_assoc();
    $total_sub = intval($r['count']);
}

// Hostel vs Day Boarder
$hostel_count = 0;
$day_count = 0;
$res = $conn->query("SELECT hostel_border, COUNT(*) as count FROM `student_holistic_responses`" . $where_sql . " GROUP BY hostel_border");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        if ($r['hostel_border'] === 'Hostel') $hostel_count = intval($r['count']);
        if ($r['hostel_border'] === 'Day Boarder') $day_count = intval($r['count']);
    }
}

// Daily Self Study breakdown
$study_data = ['Less than 1 hour' => 0, '1–2 hours' => 0, '2–4 hours' => 0, 'More than 4 hours' => 0];
$res = $conn->query("SELECT self_study, COUNT(*) as count FROM `student_holistic_responses`" . $where_sql . " GROUP BY self_study");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        if (isset($study_data[$r['self_study']])) {
            $study_data[$r['self_study']] = intval($r['count']);
        }
    }
}

// Homework Regularity breakdown
$hw_data = ['Always' => 0, 'Mostly' => 0, 'Sometimes' => 0, 'Rarely' => 0];
$res = $conn->query("SELECT homework_regular, COUNT(*) as count FROM `student_holistic_responses`" . $where_sql . " GROUP BY homework_regular");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        if (isset($hw_data[$r['homework_regular']])) {
            $hw_data[$r['homework_regular']] = intval($r['count']);
        }
    }
}

// Subject Improvement counts
$subject_counts = ['Physics' => 0, 'Chemistry' => 0, 'Mathematics' => 0, 'Biology' => 0];
$res = $conn->query("SELECT improvement_subjects FROM `student_holistic_responses`" . $where_sql);
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $arr = json_decode($r['improvement_subjects'] ?? '[]', true);
        if (is_array($arr)) {
            foreach ($arr as $s) {
                if (isset($subject_counts[$s])) {
                    $subject_counts[$s]++;
                }
            }
        }
    }
}

// Chronosphere Course enrollments
$course_counts = [
    'Python' => 0, 'AI & Machine Learning' => 0, 'Robotics' => 0,
    'Graphic Designing' => 0, 'Web Development' => 0, 'App Development' => 0,
    'Game Development' => 0, 'Video Editing' => 0, 'Coding Fundamentals' => 0
];
$res = $conn->query("SELECT chronosphere_courses FROM `student_holistic_responses`" . $where_sql);
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $arr = json_decode($r['chronosphere_courses'] ?? '[]', true);
        if (is_array($arr)) {
            foreach ($arr as $c) {
                // If it starts with "Other:", we don't count it under standard courses or count it as 'Other'
                if (isset($course_counts[$c])) {
                    $course_counts[$c]++;
                }
            }
        }
    }
}

// Discipline indicators
$rules_agree = 0; $uniform_agree = 0; $respect_agree = 0;
$res = $conn->query("SELECT 
    SUM(CASE WHEN discipline_rules IN ('Strongly Agree', 'Agree') THEN 1 ELSE 0 END) as rules,
    SUM(CASE WHEN discipline_uniform IN ('Strongly Agree', 'Agree') THEN 1 ELSE 0 END) as uniform,
    SUM(CASE WHEN discipline_respect IN ('Strongly Agree', 'Agree') THEN 1 ELSE 0 END) as respect
    FROM `student_holistic_responses`" . $where_sql);
if ($res) {
    $r = $res->fetch_assoc();
    $rules_agree = intval($r['rules']);
    $uniform_agree = intval($r['uniform']);
    $respect_agree = intval($r['respect']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.classList.add('light-theme'); // wait, let's keep it simple
            document.documentElement.classList.add('dark-theme');
        }
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holistic Report - Administration Dashboard</title>
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f0f7ff;
            --accent-blue: #0284c7;
            --accent-blue-glow: rgba(2, 132, 199, 0.15);
            --accent-indigo: #4f46e5;
            --card-bg: rgba(255, 255, 255, 0.8);
            --card-border: rgba(147, 197, 253, 0.4);
            --text-primary: #0f172a;
            --text-secondary: #334155;
            --text-muted: #64748b;
            --input-bg: rgba(255, 255, 255, 0.9);
            --input-border: rgba(148, 163, 184, 0.3);
            --input-focus: #0284c7;
            --success: #10b981;
            --error: #ef4444;
            --glow-color: rgba(56, 189, 248, 0.2);
            --table-header-bg: rgba(2, 132, 199, 0.05);
        }

        .dark-theme {
            --bg-color: #070d19;
            --accent-blue: #38bdf8;
            --accent-blue-glow: rgba(56, 189, 248, 0.15);
            --accent-indigo: #818cf8;
            --card-bg: rgba(15, 23, 42, 0.75);
            --card-border: rgba(56, 189, 248, 0.15);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --input-bg: rgba(255, 255, 255, 0.03);
            --input-border: rgba(255, 255, 255, 0.1);
            --input-focus: #38bdf8;
            --glow-color: rgba(56, 189, 248, 0.3);
            --table-header-bg: rgba(56, 189, 248, 0.05);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.3s, color 0.3s;
        }

        h1, h2, h3, h4, .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* Navbar style */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 2rem;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .dark-theme nav {
            background: rgba(7, 13, 25, 0.8);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .logo img {
            height: 38px;
            width: auto;
        }

        .logo span {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-indigo));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .theme-toggle, .logout-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 1.1rem;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid var(--card-border);
            text-decoration: none;
        }

        .theme-toggle:hover, .logout-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        /* Container Layout */
        .dashboard-container {
            max-width: 1400px;
            width: 95%;
            margin: 2.5rem auto;
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            flex-grow: 1;
        }

        @media (min-width: 1024px) {
            .dashboard-container {
                grid-template-columns: 280px 1fr;
            }
        }

        /* Sidebar Glass Card */
        .sidebar-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 1.75rem;
            height: fit-content;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 100px;
        }

        .sidebar-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1.25rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-title i {
            color: var(--accent-blue);
        }

        .filter-group {
            margin-bottom: 1.5rem;
        }

        .filter-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .filter-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--accent-blue);
        }

        /* Main Panel content */
        .main-panel {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* Metric Grid */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }

        .metric-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
            position: relative;
            overflow: hidden;
        }

        .metric-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--accent-blue);
        }

        .metric-card.indigo::after {
            background: var(--accent-indigo);
        }

        .metric-card.success::after {
            background: var(--success);
        }

        .metric-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: rgba(2, 132, 199, 0.08);
            color: var(--accent-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .metric-card.indigo .metric-icon {
            background: rgba(79, 70, 229, 0.08);
            color: var(--accent-indigo);
        }

        .metric-card.success .metric-icon {
            background: rgba(16, 185, 129, 0.08);
            color: var(--success);
        }

        .metric-info h3 {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .metric-info p {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        /* Charts/Stats Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .chart-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.03);
        }

        .chart-header {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--card-border);
            padding-bottom: 0.5rem;
        }

        .chart-header i {
            color: var(--accent-blue);
        }

        /* CSS-based Bar Chart lists */
        .chart-bar-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .bar-item {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .bar-label-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .bar-track {
            height: 10px;
            background: rgba(148, 163, 184, 0.15);
            border-radius: 6px;
            overflow: hidden;
            position: relative;
        }

        .bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent-blue), var(--accent-indigo));
            border-radius: 6px;
            transition: width 0.8s ease-in-out;
        }

        /* Submissions List Card */
        .submissions-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.03);
        }

        .card-toolbar {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 600px) {
            .card-toolbar {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        .search-input {
            padding: 0.6rem 1rem;
            border-radius: 8px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            color: var(--text-primary);
            font-size: 0.9rem;
            min-width: 250px;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--accent-blue);
        }

        .btn-toolbar {
            display: flex;
            gap: 0.75rem;
        }

        .btn {
            padding: 0.6rem 1.25rem;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid transparent;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-indigo));
            color: #fff;
        }

        .btn-primary:hover {
            box-shadow: 0 4px 12px var(--glow-color);
        }

        .btn-excel {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border-color: rgba(16, 185, 129, 0.3);
        }

        .btn-excel:hover {
            background: #10b981;
            color: #fff;
        }

        .btn-print {
            background: rgba(79, 70, 229, 0.1);
            color: var(--accent-indigo);
            border-color: rgba(79, 70, 229, 0.3);
        }

        .btn-print:hover {
            background: var(--accent-indigo);
            color: #fff;
        }

        /* Table styles */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--card-border);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
            text-align: left;
        }

        .data-table th {
            padding: 1rem;
            background: var(--table-header-bg);
            font-weight: 600;
            color: var(--text-primary);
            border-bottom: 1px solid var(--card-border);
        }

        .data-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--card-border);
            color: var(--text-secondary);
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-hostel {
            background: rgba(2, 132, 199, 0.1);
            color: var(--accent-blue);
        }

        .badge-day {
            background: rgba(79, 70, 229, 0.1);
            color: var(--accent-indigo);
        }

        .action-links {
            display: flex;
            gap: 0.75rem;
        }

        .action-btn {
            color: var(--accent-blue);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            transition: color 0.2s;
        }

        .action-btn:hover {
            color: var(--accent-indigo);
        }

        .action-btn.delete {
            color: var(--error);
        }

        .action-btn.delete:hover {
            color: #b91c1c;
        }

        /* Glass Card Base Style */
        .glass-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: all 0.3s ease;
        }

        /* Form Controls for Login */
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .field-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .input-control {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 12px;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .input-control:focus {
            outline: none;
            border-color: var(--input-focus);
            box-shadow: 0 0 0 4px var(--glow-color);
        }

        /* Login Layout */
        .login-card {
            max-width: 420px;
            width: 90%;
            margin: 6rem auto;
        }

        /* Footer styling */
        footer {
            margin-top: auto;
            padding: 2rem;
            text-align: center;
            border-top: 1px solid var(--card-border);
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            font-size: 0.85rem;
            color: var(--text-muted);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .dark-theme footer {
            background: rgba(7, 13, 25, 0.4);
        }

        footer .logo-badge {
            background: #ffffff;
            padding: 2px 6px;
            border-radius: 4px;
            height: 22px;
            display: inline-flex;
            align-items: center;
        }

        footer .logo-badge img {
            height: 16px;
            width: auto;
        }
    </style>
</head>
<body>

    <nav>
        <a href="#" class="logo">
            <img src="logo.png" alt="MVA Logo">
            <span>Student Holistic Feedback</span>
        </a>
        <div class="nav-links">
            <a href="index.php" class="btn" style="background: rgba(2, 132, 199, 0.1); color: var(--accent-blue); padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.9rem; font-family: 'Outfit'; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; border: 1px solid rgba(2, 132, 199, 0.2); margin-right: 0.5rem;"><i class="fa-solid fa-graduation-cap"></i> Student Portal</a>
            <button class="theme-toggle" id="themeBtn" title="Toggle Theme">
                <i class="fa-solid fa-moon"></i>
            </button>
            <?php if (isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true): ?>
                <a href="dashboard.php?action=logout" class="logout-btn" title="Logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- ADMIN LOGIN INTERFACE -->
    <?php if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true): ?>
        <div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 70vh; padding: 1.5rem 0;">
            <div class="glass-card login-card" style="box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.08); text-align: center;">
                <div class="header-section" style="margin-bottom: 1.5rem; text-align: center;">
                    <img src="logo.png" class="mva-logo" alt="Macro Vision Academy Logo" style="height: 50px; display: block; margin: 0 auto 0.75rem auto;">
                    <h2 class="font-outfit" style="font-size: 1.15rem; margin-bottom: 0.25rem;">Macro Vision Academy</h2>
                    <h1 style="font-size: 1.45rem; margin-bottom: 0.25rem; font-weight: 700;">Admin Portal Login</h1>
                    <p style="color: var(--text-muted); font-size: 0.88rem;">Student Holistic Report Dashboard</p>
                </div>

                <?php if (!empty($auth_error)): ?>
                    <div style="background: rgba(239, 68, 68, 0.1); border-left: 3px solid var(--error); padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.9rem; color: var(--error); text-align: left;">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $auth_error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="dashboard.php">
                    <div class="form-group" style="text-align: left;">
                        <label class="field-label">Administrative Passcode</label>
                        <input type="password" name="login_passcode" class="input-control" placeholder="Enter secure passcode" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; border-radius: 12px; font-weight: 600;">
                        Authenticate <i class="fa-solid fa-lock-open"></i>
                    </button>
                </form>
            </div>
        </div>
    <?php else: ?>

        <!-- MAIN ADMIN DASHBOARD -->
        <div class="dashboard-container">
            
            <!-- Filters Sidebar -->
            <aside class="sidebar-card">
                <div class="sidebar-title">
                    <i class="fa-solid fa-filter"></i> Filters & Utilities
                </div>
                
                <form id="filterForm" method="GET" action="dashboard.php">
                    <div class="filter-group">
                        <label class="filter-label">Class Filter</label>
                        <select name="class_filter" class="filter-select" id="sidebar_class_select" onchange="this.form.submit()">
                            <option value="">All Classes</option>
                            <option value="Class 9" <?php if ($class_filter === 'Class 9') echo 'selected'; ?>>Class 9</option>
                            <option value="Class 10" <?php if ($class_filter === 'Class 10') echo 'selected'; ?>>Class 10</option>
                            <option value="Class 11" <?php if ($class_filter === 'Class 11') echo 'selected'; ?>>Class 11</option>
                            <option value="Class 12" <?php if ($class_filter === 'Class 12') echo 'selected'; ?>>Class 12</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Section Filter</label>
                        <select name="section_filter" class="filter-select" id="sidebar_section_select" onchange="this.form.submit()">
                            <option value="">All Sections</option>
                            <!-- Sections will be injected based on class -->
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Boarder Status Filter</label>
                        <select name="boarding_filter" class="filter-select" id="sidebar_boarding_select" onchange="this.form.submit()">
                            <option value="">All Boarders</option>
                            <option value="Hostel" <?php if ($boarding_filter === 'Hostel') echo 'selected'; ?>>Hostel</option>
                            <option value="Day Boarder" <?php if ($boarding_filter === 'Day Boarder') echo 'selected'; ?>>Day Boarder</option>
                        </select>
                    </div>
                </form>

                <div class="sidebar-title" style="margin-top: 2rem; margin-bottom: 1rem;">
                    <i class="fa-solid fa-file-export"></i> Reports
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <a href="dashboard.php?action=export&class_filter=<?php echo urlencode($class_filter); ?>&section_filter=<?php echo urlencode($section_filter); ?>&boarding_filter=<?php echo urlencode($boarding_filter); ?>" class="btn btn-excel" style="justify-content: flex-start;">
                        <i class="fa-solid fa-file-excel"></i> Export Excel (4 Sheets)
                    </a>
                    
                    <button onclick="handlePrintBooklet()" class="btn btn-print" style="justify-content: flex-start; width: 100%; border: none; font-size: 0.9rem; font-weight: 500;">
                        <i class="fa-solid fa-print"></i> Print PDF Booklet
                    </button>
                </div>
            </aside>

            <!-- Main Dashboard Panels -->
            <main class="main-panel">
                
                <!-- Welcome Title -->
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h1 style="font-size: 1.8rem; font-weight: 700;">Holistic Development Analytics</h1>
                        <p style="color: var(--text-muted); font-size: 0.95rem;">Macro Vision Academy &bull; Parent Teacher Meeting (PTM) Reports</p>
                    </div>
                    <?php if (!empty($class_filter) || !empty($section_filter)): ?>
                        <div style="background: var(--table-header-bg); padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600; color: var(--accent-blue); border: 1px solid var(--card-border);">
                            Active Filters: <?php echo htmlspecialchars($class_filter . ' ' . $section_filter); ?>
                            <a href="dashboard.php" style="color: var(--error); margin-left: 0.5rem; text-decoration: none;" title="Clear Filters"><i class="fa-solid fa-circle-xmark"></i></a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Statistics Metrics Grid -->
                <div class="metrics-grid">
                    <div class="metric-card">
                        <div class="metric-icon"><i class="fa-solid fa-clipboard-user"></i></div>
                        <div class="metric-info">
                            <h3>Total Reports</h3>
                            <p><?php echo $total_sub; ?></p>
                        </div>
                    </div>
                    <div class="metric-card indigo">
                        <div class="metric-icon"><i class="fa-solid fa-hotel"></i></div>
                        <div class="metric-info">
                            <h3>Boarding Ratio</h3>
                            <p style="font-size: 1.15rem; font-weight: 600; line-height: 1.4;">
                                <?php 
                                    if ($total_sub > 0) {
                                        $hostel_p = round(($hostel_count / $total_sub) * 100);
                                        $day_p = round(($day_count / $total_sub) * 100);
                                        echo "Hostel: $hostel_p%<br>Day: $day_p%";
                                    } else {
                                        echo "0% / 0%";
                                    }
                                ?>
                            </p>
                        </div>
                    </div>
                    <div class="metric-card success">
                        <div class="metric-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="metric-info">
                            <h3>Discipline Grade</h3>
                            <p>
                                <?php 
                                    if ($total_sub > 0) {
                                        $avg_rules = ($rules_agree / $total_sub) * 100;
                                        $avg_uniform = ($uniform_agree / $total_sub) * 100;
                                        $avg_respect = ($respect_agree / $total_sub) * 100;
                                        $overall_discipline = round(($avg_rules + $avg_uniform + $avg_respect) / 3);
                                        echo $overall_discipline . "% Agree";
                                    } else {
                                        echo "0%";
                                    }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Visual Charts Grid -->
                <div class="charts-grid">
                    
                    <!-- Self Study Hours distribution -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <span><i class="fa-solid fa-clock"></i> Daily Self-Study Hours</span>
                        </div>
                        <div class="chart-bar-list">
                            <?php foreach ($study_data as $lbl => $count): 
                                $pct = ($total_sub > 0) ? round(($count / $total_sub) * 100) : 0;
                            ?>
                                <div class="bar-item">
                                    <div class="bar-label-row">
                                        <span><?php echo $lbl; ?></span>
                                        <span><?php echo "$count ($pct%)"; ?></span>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill" style="width: <?php echo $pct; ?>%;"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Subjects needing improvement -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <span><i class="fa-solid fa-triangle-exclamation"></i> Support Required (Subject-wise)</span>
                        </div>
                        <div class="chart-bar-list">
                            <?php 
                            arsort($subject_counts);
                            foreach ($subject_counts as $sub => $count): 
                                $pct = ($total_sub > 0) ? round(($count / $total_sub) * 100) : 0;
                            ?>
                                <div class="bar-item">
                                    <div class="bar-label-row">
                                        <span><?php echo $sub; ?></span>
                                        <span><?php echo "$count students ($pct%)"; ?></span>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill" style="width: <?php echo $pct; ?>%; background: linear-gradient(90deg, #38bdf8, var(--accent-indigo));"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Homework regularities -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <span><i class="fa-solid fa-pen-clip"></i> Homework Completion Regularity</span>
                        </div>
                        <div class="chart-bar-list">
                            <?php foreach ($hw_data as $lbl => $count): 
                                $pct = ($total_sub > 0) ? round(($count / $total_sub) * 100) : 0;
                            ?>
                                <div class="bar-item">
                                    <div class="bar-label-row">
                                        <span><?php echo $lbl; ?></span>
                                        <span><?php echo "$count ($pct%)"; ?></span>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill" style="width: <?php echo $pct; ?>%; background: linear-gradient(90deg, #10b981, #34d399);"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Popular Chronosphere courses -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <span><i class="fa-solid fa-code"></i> Chronosphere Technical Course Trends</span>
                        </div>
                        <div class="chart-bar-list">
                            <?php 
                            arsort($course_counts);
                            $top_courses = array_slice($course_counts, 0, 4);
                            foreach ($top_courses as $course => $count): 
                                $pct = ($total_sub > 0) ? round(($count / $total_sub) * 100) : 0;
                            ?>
                                <div class="bar-item">
                                    <div class="bar-label-row">
                                        <span><?php echo $course; ?></span>
                                        <span><?php echo "$count enrolled ($pct%)"; ?></span>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill" style="width: <?php echo $pct; ?>%; background: linear-gradient(90deg, var(--accent-blue), #818cf8);"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <!-- Submissions Table Card -->
                <div class="submissions-card">
                    
                    <div class="card-header" style="font-size: 1.15rem; font-weight: 600; margin-bottom: 1.25rem;">
                        <i class="fa-solid fa-list-ul"></i> Submitted Student Logs
                    </div>

                    <div class="card-toolbar">
                        <input type="text" id="searchBox" class="search-input" placeholder="Search by Student Name..." onkeyup="filterSubmissions()">
                        
                        <div class="btn-toolbar">
                            <span style="color: var(--text-muted); font-size: 0.85rem; display: flex; align-items: center;" id="recordCount">
                                Showing <?php echo $total_sub; ?> records
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table" id="submissionsTable">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Section</th>
                                    <th>Boarding</th>
                                    <th>Submission Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $query = $conn->query("SELECT * FROM `student_holistic_responses`" . $where_sql . " ORDER BY created_at DESC");
                                if ($query && $query->num_rows > 0):
                                    while ($row = $query->fetch_assoc()):
                                ?>
                                        <tr class="submission-row">
                                            <td class="student-name" style="font-weight: 600; color: var(--text-primary);">
                                                <?php echo htmlspecialchars($row['student_name']); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['class']); ?></td>
                                            <td><?php echo htmlspecialchars($row['section']); ?></td>
                                            <td>
                                                <span class="badge <?php echo ($row['hostel_border'] === 'Hostel') ? 'badge-hostel' : 'badge-day'; ?>">
                                                    <?php echo htmlspecialchars($row['hostel_border']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                                            <td>
                                                <div class="action-links">
                                                    <a href="pdf_report.php?id=<?php echo $row['id']; ?>" target="_blank" class="action-btn">
                                                        <i class="fa-solid fa-print"></i> View Report Card
                                                    </a>
                                                    <a href="dashboard.php?action=delete&id=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this submission?');">
                                                        <i class="fa-solid fa-trash-can"></i> Delete
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                            No student records found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>

            </main>

        </div>
    <?php endif; ?>

    <footer>
        <div>&copy; 2026 FacultyFeedback System: Developed by Chronosphere Robogen Ltd</div>
        <div class="logo-badge">
            <img src="chronosphere_logo.png" alt="Chronosphere Logo">
        </div>
    </footer>

    <script>
        // Class sections (to populate section filter sidebar)
        const classSections = {
            "Class 9": [
                "9Th-CATALYST", "9Th-CLAUDE", "9Th-DEFENDER", "9Th-EAGLE", "9Th-ELEVEN LABS", "9Th-FALCON", "9Th-HELIX", "9Th-JAGUAR", "9Th-MOMENTUM", "9Th-RUNWAY ML", "9Th-TABNINE", "9Th-VECTOR", "9Th-ZENITH"
            ],
            "Class 10": [
                "10Th-ATLAS", "10Th-BLOOM", "10Th-CAPCUT AI", "10Th-CIPHER", "10Th-COHERE AI", "10Th-FUTUREX", "10Th-JASPER AI", "10Th-MATRIX", "10Th-MISTRAL AI", "10Th-ORBIT", "10Th-QUANTUM", "10Th-TITAN", "10Th-UNIX"
            ],
            "Class 11": [
                "11TH BIO - API", "11TH BIO - INFOSYS", "11TH BIO - LLM", "11TH BIO - TCS", "11TH BIO - TESLA",
                "11TH BIOLOGY - BIOME", "11TH BIOLOGY - FAUNA", "11TH BIOLOGY - FLORA", "11TH BIOLOGY - GENOME",
                "11TH COMM - GROW", "11TH COMM - NASDAQ", "11TH COMM - NIFTY", "11TH COMM - ZERODHA",
                "11TH COMMERCE", "11TH MATH - ACCENTURE", "11TH MATH - ADOBE", "11TH MATH - AMAZON",
                "11TH MATH - CISCO", "11TH MATH - GROK", "11TH MATH - META", "11TH MATH - NLP",
                "11TH MATH - NVIDIA", "11TH MATH - RPA", "11TH MATH - STAR", "11TH MATH - TESLA"
            ],
            "Class 12": [
                "12TH BIO - AR", "12TH BIO - AWS", "12TH BIO - DREAMERS", "12TH BIO - ORACLE", "12TH BIO - STAR",
                "12TH BIO - TESLA", "12TH BIO - TITAN", "12TH BIO - TWITTER", "12TH BIO - VR",
                "12TH COMM - CAPITA", "12TH COMM - FINIX", "12th COMMERCE", "12TH COMMERCE - GROW",
                "12TH COMMERCE - INVESTA", "12TH MATH - AI", "12TH MATH - APPLE", "12TH MATH - CATALYST",
                "12TH MATH - CHAMPION", "12TH MATH - GOOGLE", "12TH MATH - IBM", "12TH MATH - INCREDIBLES",
                "12TH MATH - MICROSOFT", "12TH MATH - ML", "12TH MATH - ORACLE", "12TH MATH - STAR",
                "12TH MATH - TESLA"
            ]
        };

        const activeClass = "<?php echo $class_filter; ?>";
        const activeSection = "<?php echo $section_filter; ?>";

        const sectionSelect = document.getElementById('sidebar_section_select');
        if (sectionSelect) {
            sectionSelect.innerHTML = '<option value="">All Sections</option>';
            
            if (activeClass && classSections[activeClass]) {
                classSections[activeClass].forEach(sec => {
                    const opt = document.createElement('option');
                    opt.value = sec;
                    opt.textContent = sec;
                    if (sec === activeSection) opt.selected = true;
                    sectionSelect.appendChild(opt);
                });
            } else {
                // Combine all sections if class not selected
                Object.keys(classSections).forEach(cls => {
                    classSections[cls].forEach(sec => {
                        const opt = document.createElement('option');
                        opt.value = sec;
                        opt.textContent = sec + " (" + cls + ")";
                        if (sec === activeSection) opt.selected = true;
                        sectionSelect.appendChild(opt);
                    });
                });
            }
        }

        // Theme management
        const themeBtn = document.getElementById('themeBtn');
        themeBtn.addEventListener('click', () => {
            const root = document.documentElement;
            if (root.classList.contains('dark-theme')) {
                root.classList.remove('dark-theme');
                localStorage.setItem('theme', 'light');
                themeBtn.innerHTML = '<i class="fa-solid fa-moon"></i>';
            } else {
                root.classList.add('dark-theme');
                localStorage.setItem('theme', 'dark');
                themeBtn.innerHTML = '<i class="fa-solid fa-sun"></i>';
            }
        });

        if (document.documentElement.classList.contains('dark-theme')) {
            themeBtn.innerHTML = '<i class="fa-solid fa-sun"></i>';
        } else {
            themeBtn.innerHTML = '<i class="fa-solid fa-moon"></i>';
        }

        // Submissions table real-time filter search
        function filterSubmissions() {
            const searchVal = document.getElementById('searchBox').value.toLowerCase().trim();
            const rows = document.querySelectorAll('.submission-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const nameText = row.querySelector('.student-name').textContent.toLowerCase();
                if (nameText.includes(searchVal)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            const countText = document.getElementById('recordCount');
            if (countText) {
                countText.textContent = `Showing ${visibleCount} records`;
            }
        }

        // Print PDF booklet validation
        function handlePrintBooklet() {
            const classVal = document.getElementById('sidebar_class_select').value;
            const sectionVal = document.getElementById('sidebar_section_select').value;
            const boardingVal = document.getElementById('sidebar_boarding_select').value;
            
            if (!classVal && !sectionVal && !boardingVal) {
                alert('Please select Class filter, Section filter, or Boarder status to print.');
                document.getElementById('sidebar_class_select').focus();
                return;
            }
            
            const url = `pdf_report.php?action=batch&class=${encodeURIComponent(classVal)}&section=${encodeURIComponent(sectionVal)}&boarding=${encodeURIComponent(boardingVal)}`;
            window.open(url, '_blank');
        }
    </script>
</body>
</html>
