<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Ensure database connection
$conn = require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// Read raw JSON body
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid or empty JSON payload received.'
    ]);
    exit;
}

// 1. Capture and sanitize student info
$student_name = isset($data['student_name']) ? trim(htmlspecialchars($data['student_name'])) : '';
$class = isset($data['class']) ? trim(htmlspecialchars($data['class'])) : '';
$stream = isset($data['stream']) ? trim(htmlspecialchars($data['stream'])) : '';
$section = isset($data['section']) ? trim(htmlspecialchars($data['section'])) : '';
$hostel_border = isset($data['hostel_border']) ? trim(htmlspecialchars($data['hostel_border'])) : '';
$device_token = isset($data['device_token']) ? trim(htmlspecialchars($data['device_token'])) : '';

// Validation of required student fields
if (empty($student_name) || empty($class) || empty($section) || empty($hostel_border)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Student name, class, section, and boarding status details are required.'
    ]);
    exit;
}

if (($class === 'Class 11' || $class === 'Class 12') && empty($stream)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Stream is required for Class 11 and Class 12.'
    ]);
    exit;
}

// Check device duplicate submission
if (!empty($device_token)) {
    $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM `student_holistic_responses` WHERE device_token = ?");
    $check_stmt->bind_param("s", $device_token);
    $check_stmt->execute();
    $res = $check_stmt->get_result()->fetch_assoc();
    $check_stmt->close();
    if ($res['count'] > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Multiple submissions from the same device are not allowed.'
        ]);
        exit;
    }
}

// Check name + class + section duplicate
$check_name_stmt = $conn->prepare("SELECT COUNT(*) as count FROM `student_holistic_responses` WHERE student_name = ? AND class = ? AND section = ?");
$check_name_stmt->bind_param("sss", $student_name, $class, $section);
$check_name_stmt->execute();
$res_name = $check_name_stmt->get_result()->fetch_assoc();
$check_name_stmt->close();
if ($res_name['count'] > 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'A report has already been submitted under this Student Name in this class & section.'
    ]);
    exit;
}

// 2. Capture and validate academic & holistic fields
$self_study = isset($data['self_study']) ? trim(htmlspecialchars($data['self_study'])) : '';
$homework_regular = isset($data['homework_regular']) ? trim(htmlspecialchars($data['homework_regular'])) : '';

$improvement_subjects_arr = isset($data['improvement_subjects']) ? $data['improvement_subjects'] : [];
$improvement_subjects = is_array($improvement_subjects_arr) ? json_encode(array_map('htmlspecialchars', $improvement_subjects_arr)) : '[]';

// Section C
$morning_assembly_participation = isset($data['morning_assembly_participation']) ? trim(htmlspecialchars($data['morning_assembly_participation'])) : '';
$morning_assembly_topic = isset($data['morning_assembly_topic']) ? trim(htmlspecialchars($data['morning_assembly_topic'])) : '';
$morning_assembly_date = isset($data['morning_assembly_date']) ? trim(htmlspecialchars($data['morning_assembly_date'])) : '';

$chronosphere_visit = isset($data['chronosphere_visit']) ? trim(htmlspecialchars($data['chronosphere_visit'])) : '';
$chronosphere_courses_arr = isset($data['chronosphere_courses']) ? $data['chronosphere_courses'] : [];
$chronosphere_courses = is_array($chronosphere_courses_arr) ? json_encode(array_map('htmlspecialchars', $chronosphere_courses_arr)) : '[]';

$sports_regular = isset($data['sports_regular']) ? trim(htmlspecialchars($data['sports_regular'])) : '';
$sports_names = isset($data['sports_names']) ? trim(htmlspecialchars($data['sports_names'])) : '';

$brain_booster_sessions = isset($data['brain_booster_sessions']) ? trim(htmlspecialchars($data['brain_booster_sessions'])) : '';

$zenith_participation = isset($data['zenith_participation']) ? trim(htmlspecialchars($data['zenith_participation'])) : '';
$zenith_role = isset($data['zenith_role']) ? trim(htmlspecialchars($data['zenith_role'])) : '';

$astra_nexus = isset($data['astra_nexus']) ? trim(htmlspecialchars($data['astra_nexus'])) : '';
$astra_nexus_activity = isset($data['astra_nexus_activity']) ? trim(htmlspecialchars($data['astra_nexus_activity'])) : '';

$darbar_sessions = isset($data['darbar_sessions']) ? trim(htmlspecialchars($data['darbar_sessions'])) : '';
$workshops_attended = isset($data['workshops_attended']) ? trim(htmlspecialchars($data['workshops_attended'])) : '';
$workshops_topics = isset($data['workshops_topics']) ? trim(htmlspecialchars($data['workshops_topics'])) : '';

$mcu_participation = isset($data['mcu_participation']) ? trim(htmlspecialchars($data['mcu_participation'])) : '';
$mcu_event_name = isset($data['mcu_event_name']) ? trim(htmlspecialchars($data['mcu_event_name'])) : '';

$mvmun_participation = isset($data['mvmun_participation']) ? trim(htmlspecialchars($data['mvmun_participation'])) : '';
$mvmun_committee = isset($data['mvmun_committee']) ? trim(htmlspecialchars($data['mvmun_committee'])) : '';

$other_activity = isset($data['other_activity']) ? trim(htmlspecialchars($data['other_activity'])) : '';
$other_activity_mention = isset($data['other_activity_mention']) ? trim(htmlspecialchars($data['other_activity_mention'])) : '';

// Section D
$leadership_roles_arr = isset($data['leadership_roles']) ? $data['leadership_roles'] : [];
$leadership_roles = is_array($leadership_roles_arr) ? json_encode(array_map('htmlspecialchars', $leadership_roles_arr)) : '[]';

// Section F
$discipline_rules = isset($data['discipline_rules']) ? trim(htmlspecialchars($data['discipline_rules'])) : '';
$discipline_uniform = isset($data['discipline_uniform']) ? trim(htmlspecialchars($data['discipline_uniform'])) : '';
$discipline_respect = isset($data['discipline_respect']) ? trim(htmlspecialchars($data['discipline_respect'])) : '';

// Section G
$personal_growth_arr = isset($data['personal_growth']) ? $data['personal_growth'] : [];
$personal_growth = is_array($personal_growth_arr) ? json_encode(array_map('htmlspecialchars', $personal_growth_arr)) : '[]';

// Section J
$goal_academic = isset($data['goal_academic']) ? trim(htmlspecialchars($data['goal_academic'])) : '';
$goal_personal = isset($data['goal_personal']) ? trim(htmlspecialchars($data['goal_personal'])) : '';
$goal_competitive = isset($data['goal_competitive']) ? trim(htmlspecialchars($data['goal_competitive'])) : '';

// Section K
$message_parents = isset($data['message_parents']) ? trim(htmlspecialchars($data['message_parents'])) : '';

// Section L
$student_declaration = isset($data['student_declaration']) ? trim(htmlspecialchars($data['student_declaration'])) : '';
$declaration_name = isset($data['declaration_name']) ? trim(htmlspecialchars($data['declaration_name'])) : '';
$declaration_date = isset($data['declaration_date']) ? trim(htmlspecialchars($data['declaration_date'])) : '';

// Validate crucial fields
if (empty($self_study) || empty($homework_regular) || empty($discipline_rules) || empty($discipline_uniform) || empty($discipline_respect) || $student_declaration !== 'Yes' || empty($declaration_name) || empty($declaration_date)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Please complete all required fields and accept the declaration.'
    ]);
    exit;
}

// Prepare SQL statement for inserting responses
$sql = "INSERT INTO `student_holistic_responses` (
    `student_name`, `class`, `stream`, `section`, `hostel_border`,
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
) VALUES (
    ?, ?, ?, ?, ?,
    ?, ?, ?,
    ?, ?, ?,
    ?, ?,
    ?, ?,
    ?,
    ?, ?,
    ?, ?,
    ?, ?, ?,
    ?, ?,
    ?, ?,
    ?, ?,
    ?,
    ?, ?, ?,
    ?,
    ?, ?, ?,
    ?,
    ?, ?, ?,
    ?
)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database statement preparation failed: ' . $conn->error
    ]);
    exit;
}

// Bind parameters (42 total parameters)
$stmt->bind_param(
    "ssssssssssssssssssssssssssssssssssssssssss",
    $student_name, $class, $stream, $section, $hostel_border,
    $self_study, $homework_regular, $improvement_subjects,
    $morning_assembly_participation, $morning_assembly_topic, $morning_assembly_date,
    $chronosphere_visit, $chronosphere_courses,
    $sports_regular, $sports_names,
    $brain_booster_sessions,
    $zenith_participation, $zenith_role,
    $astra_nexus, $astra_nexus_activity,
    $darbar_sessions, $workshops_attended, $workshops_topics,
    $mcu_participation, $mcu_event_name,
    $mvmun_participation, $mvmun_committee,
    $other_activity, $other_activity_mention,
    $leadership_roles,
    $discipline_rules, $discipline_uniform, $discipline_respect,
    $personal_growth,
    $goal_academic, $goal_personal, $goal_competitive,
    $message_parents,
    $student_declaration, $declaration_name, $declaration_date,
    $device_token
);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Your holistic development report has been submitted successfully. Thank you!'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error recording response: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
