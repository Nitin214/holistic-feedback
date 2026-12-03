<?php
// Start session for auth check
session_start();

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database Connection
$conn = require_once 'db_connect.php';

// Auth Protection: Dashboard session is required to view these report cards
if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true) {
    die("Unauthorized Access. Please login via dashboard.php first.");
}

$responses = [];
$title_prefix = "Student Report Card";

if (isset($_GET['action']) && $_GET['action'] === 'batch') {
    $class = isset($_GET['class']) ? trim($_GET['class']) : '';
    $section = isset($_GET['section']) ? trim($_GET['section']) : '';
    $boarding = isset($_GET['boarding']) ? trim($_GET['boarding']) : '';
    
    if (empty($class) && empty($section) && empty($boarding)) {
        die("At least one filter (Class, Section, or Boarder Status) is required for batch printing.");
    }
    
    $clauses = [];
    $params = [];
    $types = "";
    
    if (!empty($class)) {
        $clauses[] = "class = ?";
        $params[] = $class;
        $types .= "s";
    }
    if (!empty($section)) {
        $clauses[] = "section = ?";
        $params[] = $section;
        $types .= "s";
    }
    if (!empty($boarding)) {
        $clauses[] = "hostel_border = ?";
        $params[] = $boarding;
        $types .= "s";
    }
    
    $where_clause = " WHERE " . implode(" AND ", $clauses);
    
    // Always sort in ascending order: Class first, Section second, then Student Name alphabetically
    $sql = "SELECT * FROM `student_holistic_responses` " . $where_clause . " ORDER BY class ASC, section ASC, student_name ASC";
    
    $stmt = $conn->prepare($sql);
    if (!empty($types)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $responses[] = $row;
    }
    $stmt->close();
    
    // Title prefix building
    $title_parts = [];
    if (!empty($class)) $title_parts[] = $class;
    if (!empty($section)) $title_parts[] = $section;
    if (!empty($boarding)) $title_parts[] = $boarding;
    $title_prefix = "Batch Booklet - " . htmlspecialchars(implode(' ', $title_parts));
} else {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        die("Invalid report ID provided.");
    }
    
    $stmt = $conn->prepare("SELECT * FROM `student_holistic_responses` WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $responses[] = $row;
    }
    $stmt->close();
    
    if (empty($responses)) {
        die("No report record found for ID: " . $id);
    }
    $title_prefix = "Report - " . htmlspecialchars($responses[0]['student_name']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title_prefix; ?> | Macro Vision Academy</title>
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: #1e293b;
            padding: 0;
            margin: 0;
        }

        /* Floating Navigation Toolbar */
        .toolbar {
            background-color: #0f172a;
            color: #fff;
            padding: 0.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .toolbar-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toolbar-actions {
            display: flex;
            gap: 0.75rem;
        }

        .t-btn {
            background-color: #0284c7;
            color: #fff;
            border: none;
            padding: 0.5rem 1.25rem;
            border-radius: 6px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
        }

        .t-btn:hover {
            background-color: #0369a1;
        }

        .t-btn-secondary {
            background-color: #334155;
        }

        .t-btn-secondary:hover {
            background-color: #475569;
        }

        /* A4 Page Layout */
        .report-page {
            width: 210mm;
            height: 297mm; /* Enforce exactly A4 height */
            margin: 1rem auto;
            background-color: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 8mm 10mm; /* Reduced padding from 15mm */
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between; /* Spacing between top content wrapper and bottom block */
            border: 2px solid #0284c7;
            border-radius: 4px;
            overflow: hidden; /* Hide screen scrollbars */
        }

        .report-content {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            flex-grow: 1; /* Stretch to fill available height, pushing signatures to bottom */
        }

        .report-page::before {
            content: '';
            position: absolute;
            top: 2.5mm;
            left: 2.5mm;
            right: 2.5mm;
            bottom: 2.5mm;
            border: 1px solid #bae6fd;
            pointer-events: none;
        }

        /* Header Style */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0284c7;
            padding-bottom: 0.3rem; /* Reduced from 0.75rem */
            margin-bottom: 0.4rem;  /* Reduced from 0.75rem */
            flex-shrink: 0; /* Prevent header squish */
        }

        .school-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .school-info img {
            height: 38px; /* Reduced from 48px */
            width: auto;
        }

        .school-title h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.15rem; /* Reduced from 1.35rem */
            font-weight: 700;
            color: #0284c7;
            line-height: 1.1;
        }

        .school-title p {
            font-size: 0.68rem; /* Reduced from 0.75rem */
            color: #64748b;
            font-weight: 500;
        }

        .report-title-section {
            text-align: right;
        }

        .report-title-section h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 0.88rem; /* Reduced from 1rem */
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .report-title-section p {
            font-size: 0.68rem;
            color: #0284c7;
            font-weight: 600;
            margin-top: 0.1rem;
        }

        /* Profile Block */
        .profile-grid {
            display: flex; /* Flex layout instead of grid for printing stability */
            width: 100%;
            border: 1px solid #bae6fd;
            background-color: #f0f9ff;
            border-radius: 6px;
            margin-bottom: 0.4rem;
            overflow: hidden;
            flex-shrink: 0; /* Force it to NEVER collapse in height */
        }

        .profile-cell {
            flex: 1; /* Distribute columns evenly */
            padding: 0.35rem 0.5rem;
            border-right: 1px solid #bae6fd;
        }

        .profile-cell:last-child {
            border-right: none;
        }

        .profile-cell h4 {
            font-size: 0.62rem; /* Reduced from 0.68rem */
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 0.1rem;
            font-weight: 600;
        }

        .profile-cell p {
            font-size: 0.78rem; /* Reduced from 0.85rem */
            font-weight: 700;
            color: #0f172a;
        }

        /* Layout Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem; /* Reduced from 0.75rem */
            margin-bottom: 0.4rem; /* Reduced from 0.75rem */
        }

        .block-card {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 0.4rem 0.6rem; /* Reduced from 0.65rem 0.85rem */
            height: 100%;
        }

        .block-title {
            font-family: 'Outfit', sans-serif;
            font-size: 0.78rem; /* Reduced from 0.85rem */
            font-weight: 700;
            color: #0284c7;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 0.15rem;
            margin-bottom: 0.35rem;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .block-title i {
            font-size: 0.75rem;
        }

        /* Items display */
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.25rem; /* Reduced from 0.4rem */
            font-size: 0.75rem; /* Reduced from 0.8rem */
            line-height: 1.25;
        }

        .info-row span.label {
            color: #64748b;
            font-weight: 500;
        }

        .info-row span.value {
            font-weight: 600;
            color: #0f172a;
            text-align: right;
            max-width: 60%;
        }

        .list-pill-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem; /* Reduced from 0.3rem */
            margin-top: 0.15rem;
        }

        .pill {
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 0.1rem 0.35rem;
            border-radius: 4px;
            font-size: 0.65rem; /* Reduced from 0.7rem */
            font-weight: 500;
            color: #334155;
        }

        /* Checkbox grid style */
        .growth-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.15rem; /* Reduced from 0.25rem */
        }

        .growth-item {
            font-size: 0.65rem; /* Reduced from 0.72rem */
            color: #475569;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .growth-item i {
            color: #10b981;
            font-size: 0.68rem;
        }

        /* Goals & Messages */
        .text-block-group {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.4rem;
            margin-bottom: 0.4rem;
        }

        .text-block {
            background-color: #f8fafc;
            border: 1px solid #f1f5f9;
            padding: 0.35rem 0.5rem;
            border-radius: 6px;
            display: flex;
            flex-direction: column;
        }

        .text-block h4 {
            font-size: 0.65rem;
            color: #0284c7;
            text-transform: uppercase;
            margin-bottom: 0.15rem;
            font-weight: 700;
        }

        .text-block p {
            font-size: 0.68rem;
            color: #334155;
            line-height: 1.3;
            font-style: italic;
            max-height: 90px;
            overflow-y: auto;
        }

        /* Goals Vertical Stack Styling */
        .goals-vertical {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            margin-bottom: 0.4rem;
        }

        .goal-row {
            background-color: #f8fafc;
            border: 1px solid #f1f5f9;
            padding: 0.35rem 0.5rem;
            border-radius: 6px;
            font-size: 0.68rem;
            line-height: 1.3;
            display: block;
        }

        .goal-row strong {
            color: #0284c7;
            text-transform: uppercase;
            font-size: 0.65rem;
            font-family: 'Outfit', sans-serif;
            margin-right: 0.25rem;
        }

        .goal-row span {
            color: #334155;
            font-style: italic;
        }

        /* Declaration Panel */
        .declaration-panel {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 6px;
            padding: 0.4rem 0.6rem;
            font-size: 0.68rem;
            margin-top: auto; /* Push declaration block down, creating space after parent message */
            margin-bottom: 0.5rem;
            flex-shrink: 0;
        }

        .declaration-text {
            color: #475569;
            margin-bottom: 0.25rem;
            line-height: 1.3;
        }

        .sign-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 1.75rem; /* Increased to give gap above signature line for signing */
            padding: 0 1rem;
            flex-shrink: 0;
        }

        .sign-box {
            text-align: center;
            width: 180px;
        }

        .sign-line {
            border-top: 1.2px solid #94a3b8;
            margin-bottom: 0.25rem;
        }

        .sign-box p {
            font-size: 0.68rem;
            font-weight: 600;
            color: #64748b;
        }

        /* Printable Footer */
        .report-footer {
            border-top: 1px solid #bae6fd;
            padding-top: 0.4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.65rem;
            color: #64748b;
        }

        .report-footer .logo-badge {
            background: #ffffff;
            padding: 1px 4px;
            border-radius: 3px;
            height: 16px;
            display: inline-flex;
            align-items: center;
            border: 1px solid #e2e8f0;
        }

        .report-footer .logo-badge img {
            height: 12px;
            width: auto;
        }

        /* Page Break helper */
        .page-break {
            page-break-after: always;
            break-after: page;
        }

        /* Printable View Adjustments */
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .toolbar {
                display: none;
            }
            .report-page {
                margin: 0;
                border: none;
                box-shadow: none;
                border-radius: 0;
                width: 210mm;
                height: 297mm; /* Force exact height on A4 print */
                max-height: 297mm;
                padding: 6mm 8mm; /* Tight margins for printing */
                overflow: hidden; /* Prevent overflow leak to page 2 */
            }
            .report-page::before {
                border-color: #0284c7;
                top: 2mm;
                left: 2mm;
                right: 2mm;
                bottom: 2mm;
            }
            .text-block p, .goal-row {
                font-size: 0.60rem; /* Compact print size */
                line-height: 1.2;
                display: -webkit-box;
                -webkit-line-clamp: 4; /* Truncate goals/messages to maximum 4 lines on print */
                -webkit-box-orient: vertical;
                overflow: hidden;
                max-height: none; /* Let all text show up to 4 lines */
                text-align: justify; /* Justify text in print */
            }
            .info-row {
                font-size: 0.72rem;
                margin-bottom: 0.15rem;
            }
            .pill {
                font-size: 0.6rem;
                padding: 0.05rem 0.25rem;
            }
            .growth-item {
                font-size: 0.6rem;
            }
            .block-card {
                padding: 0.35rem 0.5rem;
            }
            .declaration-panel {
                margin-bottom: 0.4rem;
                padding: 0.3rem 0.5rem;
            }
            .goal-row {
                padding: 0.25rem 0.4rem;
                font-size: 0.62rem;
                line-height: 1.2;
            }
            .sign-row {
                margin-top: 1.5rem; /* Print clearance gap for signing */
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    <!-- Browser Action Menu -->
    <div class="toolbar no-print" style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 1rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div class="toolbar-title">
                <i class="fa-solid fa-file-invoice"></i> Student Holistic Report Card Viewer
            </div>
            <div style="font-size: 0.72rem; color: #bae6fd; font-weight: 500; display: flex; align-items: center; gap: 0.3rem; background: rgba(2, 132, 199, 0.3); padding: 0.3rem 0.6rem; border-radius: 4px; border: 1px solid rgba(2, 132, 199, 0.4);">
                <i class="fa-solid fa-circle-info" style="color: #38bdf8;"></i>
                <span><strong>Tip:</strong> Print window me <strong>"Headers and footers"</strong> options (under More Settings) ko <strong>Uncheck</strong> kar dein taaki URL aur date na aaye.</span>
            </div>
        </div>
        <div class="toolbar-actions">
            <button onclick="window.print()" class="t-btn">
                <i class="fa-solid fa-print"></i> Print / Save PDF
            </button>
            <button onclick="window.close()" class="t-btn t-btn-secondary">
                <i class="fa-solid fa-circle-xmark"></i> Close Window
            </button>
        </div>
    </div>

    <!-- Loop responses to render reports -->
    <?php 
    $index = 0;
    foreach ($responses as $resp): 
        $index++;
        
        $improvement_subjects = json_decode($resp['improvement_subjects'] ?? '[]', true);
        $chronosphere_courses = json_decode($resp['chronosphere_courses'] ?? '[]', true);
        $leadership_roles = json_decode($resp['leadership_roles'] ?? '[]', true);
        $personal_growth = json_decode($resp['personal_growth'] ?? '[]', true);
    ?>

        <div class="report-page <?php if ($index < count($responses)) echo 'page-break'; ?>">
            <div class="report-content">
            
            <!-- School Header -->
            <div class="report-header">
                <div class="school-info">
                    <img src="logo.png" alt="Macro Vision Academy Logo">
                    <div class="school-title">
                        <h1>Macro Vision Academy, Burhanpur</h1>
                        <p>Affiliated to CBSE, New Delhi &bull; School Self-Declaration System</p>
                    </div>
                </div>
                <div class="report-title-section">
                    <h2>Holistic Development Report</h2>
                    <p>Parent Teacher Meeting (PTM) &bull; 18 July 2026</p>
                </div>
            </div>

            <!-- SECTION A: STUDENT INFORMATION -->
            <div class="block-title" style="border-bottom: none; margin-bottom: 0.25rem;">
                <i class="fa-solid fa-user"></i> Section A: Student Information
            </div>
            <div class="profile-grid">
                <div class="profile-cell">
                    <h4>Student Name</h4>
                    <p><?php echo htmlspecialchars($resp['student_name']); ?></p>
                </div>
                <div class="profile-cell">
                    <h4>Class</h4>
                    <p><?php echo htmlspecialchars($resp['class']); ?></p>
                </div>
                <?php if (!empty($resp['stream'])): ?>
                <div class="profile-cell">
                    <h4>Stream</h4>
                    <p><?php echo htmlspecialchars($resp['stream']); ?></p>
                </div>
                <?php endif; ?>
                <div class="profile-cell">
                    <h4>Section</h4>
                    <p><?php echo htmlspecialchars($resp['section']); ?></p>
                </div>
                <div class="profile-cell">
                    <h4>Boarder Status</h4>
                    <p><?php echo htmlspecialchars($resp['hostel_border']); ?></p>
                </div>
            </div>

            <!-- Content Grid 1: Academics & Leadership -->
            <div class="content-grid">
                
                <!-- Section B: Academics -->
                <div class="block-card">
                    <div class="block-title">
                        <i class="fa-solid fa-book-open"></i> Section B: Academic Habits
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Average Daily Self-Study:</span>
                        <span class="value"><?php echo htmlspecialchars($resp['self_study']); ?></span>
                    </div>

                    <div class="info-row">
                        <span class="label">Homework Completion:</span>
                        <span class="value"><?php echo htmlspecialchars($resp['homework_regular']); ?></span>
                    </div>

                    <div style="margin-top: 0.5rem;">
                        <span class="label" style="font-size: 0.72rem; font-weight: 600; text-transform: uppercase; color: #64748b; display: block; margin-bottom: 0.25rem;">Subjects Needing Maximum Improvement:</span>
                        <div class="list-pill-container">
                            <?php if (!empty($improvement_subjects)): ?>
                                <?php foreach ($improvement_subjects as $sub): ?>
                                    <span class="pill"><?php echo htmlspecialchars($sub); ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span style="font-size: 0.75rem; color: #94a3b8; font-style: italic;">None reported</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Section D: Leadership & Responsibility -->
                <div class="block-card">
                    <div class="block-title">
                        <i class="fa-solid fa-shield-halved"></i> Section D: Leadership & Roles
                    </div>
                    <div class="info-row" style="margin-bottom: 0.25rem;">
                        <span class="label">Responsibilities Undertaken this Session:</span>
                    </div>
                    <div style="margin-top: 0.25rem;">
                        <?php if (!empty($leadership_roles)): ?>
                            <span style="font-size: 0.72rem; font-weight: 600; color: #0369a1;"><?php echo htmlspecialchars(implode(', ', $leadership_roles)); ?></span>
                        <?php else: ?>
                            <span style="font-size: 0.72rem; color: #94a3b8; font-style: italic;">No specific leadership roles undertaken.</span>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Content Grid 2: Co-curricular School Participation (3 Columns for compact height) -->
            <div class="block-card" style="margin-bottom: 0.4rem; height: auto;">
                <div class="block-title">
                    <i class="fa-solid fa-users"></i> Section C: School Activities & Participation
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.75rem;">
                    
                    <!-- Column 1 -->
                    <div style="border-right: 1px solid #f1f5f9; padding-right: 0.4rem;">
                        <div class="info-row">
                            <span class="label">Morning Assembly:</span>
                            <span class="value"><?php echo htmlspecialchars($resp['morning_assembly_participation']); ?></span>
                        </div>
                        <?php if ($resp['morning_assembly_participation'] === 'Yes'): ?>
                            <div class="info-row" style="padding-left: 0.5rem; font-size: 0.7rem; margin-bottom: 0.1rem;">
                                <span class="label">Topic:</span>
                                <span class="value" style="font-style: italic;"><?php echo htmlspecialchars($resp['morning_assembly_topic']); ?></span>
                            </div>
                            <?php if (!empty($resp['morning_assembly_date'])): ?>
                                <div class="info-row" style="padding-left: 0.5rem; font-size: 0.7rem; margin-bottom: 0.1rem;">
                                    <span class="label">Date:</span>
                                    <span class="value"><?php echo htmlspecialchars($resp['morning_assembly_date']); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <div class="info-row" style="margin-top: 0.3rem;">
                            <span class="label">Regular Sports:</span>
                            <span class="value"><?php echo htmlspecialchars($resp['sports_regular']); ?></span>
                        </div>
                        <?php if ($resp['sports_regular'] === 'Yes'): ?>
                            <div class="info-row" style="padding-left: 0.5rem; font-size: 0.7rem; margin-bottom: 0.1rem;">
                                <span class="label">Sports:</span>
                                <span class="value"><?php echo htmlspecialchars($resp['sports_names']); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="info-row" style="margin-top: 0.3rem;">
                            <span class="label">Brain Booster (Sessions):</span>
                            <span class="value"><?php echo !empty($resp['brain_booster_sessions']) ? htmlspecialchars($resp['brain_booster_sessions']) : '0'; ?></span>
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div style="border-right: 1px solid #f1f5f9; padding-right: 0.4rem; padding-left: 0.2rem;">
                        <div class="info-row">
                            <span class="label">Chronosphere Visit:</span>
                            <span class="value"><?php echo htmlspecialchars($resp['chronosphere_visit']); ?></span>
                        </div>
                        <?php if ($resp['chronosphere_visit'] === 'Yes' && !empty($chronosphere_courses)): ?>
                            <div style="padding-left: 0.5rem; margin-bottom: 0.3rem;">
                                <span class="label" style="font-size: 0.65rem; text-transform: uppercase; display: block; color: #64748b; font-weight: 600;">Courses:</span>
                                <span style="font-size: 0.7rem; font-weight: 600; color: #166534; display: block; line-height: 1.2;"><?php echo htmlspecialchars(implode(', ', $chronosphere_courses)); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="info-row" style="margin-top: 0.3rem;">
                            <span class="label">Darbar (Sessions):</span>
                            <span class="value"><?php echo !empty($resp['darbar_sessions']) ? htmlspecialchars($resp['darbar_sessions']) : '0'; ?></span>
                        </div>
                    </div>

                    <!-- Column 3 -->
                    <div style="padding-left: 0.2rem;">
                        <div class="info-row">
                            <span class="label">Zenith Member:</span>
                            <span class="value"><?php echo htmlspecialchars($resp['zenith_participation']); ?></span>
                        </div>
                        <?php if ($resp['zenith_participation'] === 'Yes'): ?>
                            <div class="info-row" style="padding-left: 0.5rem; font-size: 0.7rem; margin-bottom: 0.1rem;">
                                <span class="label">Role:</span>
                                <span class="value"><?php echo htmlspecialchars($resp['zenith_role']); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="info-row" style="margin-top: 0.3rem;">
                            <span class="label">Astra Nexus:</span>
                            <span class="value"><?php echo htmlspecialchars($resp['astra_nexus']); ?></span>
                        </div>
                        <?php if ($resp['astra_nexus'] === 'Yes'): ?>
                            <div class="info-row" style="padding-left: 0.5rem; font-size: 0.7rem; margin-bottom: 0.1rem;">
                                <span class="label">Activity:</span>
                                <span class="value"><?php echo htmlspecialchars($resp['astra_nexus_activity']); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="info-row" style="margin-top: 0.3rem;">
                            <span class="label">Workshops Attended:</span>
                            <span class="value"><?php echo !empty($resp['workshops_attended']) ? htmlspecialchars($resp['workshops_attended']) : '0'; ?></span>
                        </div>
                        <?php if (!empty($resp['workshops_topics'])): ?>
                            <div class="info-row" style="padding-left: 0.5rem; font-size: 0.7rem; max-height: 25px; overflow: hidden; margin-bottom: 0.1rem;">
                                <span class="label">Topics:</span>
                                <span class="value" style="font-size: 0.65rem; font-style: italic; text-overflow: ellipsis; white-space: nowrap; overflow: hidden; max-width: 90px;"><?php echo htmlspecialchars($resp['workshops_topics']); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="info-row" style="font-size: 0.7rem; margin-top: 0.3rem;">
                            <span class="label">MCU: <?php echo htmlspecialchars($resp['mcu_participation']); ?> &bull; MVMUN: <?php echo htmlspecialchars($resp['mvmun_participation']); ?> &bull; Other: <?php echo htmlspecialchars($resp['other_activity']); ?></span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Content Grid 3: Discipline & Personal Growth -->
            <div class="content-grid">
                
                <!-- Section F: Discipline -->
                <div class="block-card">
                    <div class="block-title">
                        <i class="fa-solid fa-circle-check"></i> Section F: Discipline & Conduct
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Follows School Rules:</span>
                        <span class="value" style="font-weight: 700; color: <?php echo ($resp['discipline_rules'] === 'Need Improvement') ? '#ef4444' : '#0f172a'; ?>;">
                            <?php echo htmlspecialchars($resp['discipline_rules']); ?>
                        </span>
                    </div>

                    <div class="info-row">
                        <span class="label">Maintains Proper Uniform:</span>
                        <span class="value" style="font-weight: 700; color: <?php echo ($resp['discipline_uniform'] === 'Need Improvement') ? '#ef4444' : '#0f172a'; ?>;">
                            <?php echo htmlspecialchars($resp['discipline_uniform']); ?>
                        </span>
                    </div>

                    <div class="info-row">
                        <span class="label">Respects Teachers & Peers:</span>
                        <span class="value" style="font-weight: 700; color: <?php echo ($resp['discipline_respect'] === 'Need Improvement') ? '#ef4444' : '#0f172a'; ?>;">
                            <?php echo htmlspecialchars($resp['discipline_respect']); ?>
                        </span>
                    </div>
                </div>

                <!-- Section G: Personal Growth Indicators -->
                <div class="block-card">
                    <div class="block-title">
                        <i class="fa-solid fa-arrow-trend-up"></i> Section G: Core Improvements
                    </div>
                    <div class="growth-grid">
                        <?php 
                        $all_attributes = ['Confidence', 'Communication', 'Public Speaking', 'Leadership', 'Discipline', 'Time Management', 'Teamwork', 'Problem Solving', 'Critical Thinking', 'Creativity'];
                        foreach ($all_attributes as $attr):
                            $has_improved = in_array($attr, $personal_growth);
                        ?>
                            <div class="growth-item" style="opacity: <?php echo $has_improved ? '1' : '0.4'; ?>;">
                                <i class="<?php echo $has_improved ? 'fa-regular fa-square-check' : 'fa-regular fa-square'; ?>"></i>
                                <span><?php echo $attr; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <!-- Goals section (Stacked vertically for maximum space saving) -->
            <div class="goals-vertical">
                <div class="goal-row">
                    <strong>Academic Goal &bull;</strong> <span><?php echo !empty($resp['goal_academic']) ? htmlspecialchars($resp['goal_academic']) : 'N/A'; ?></span>
                </div>
                <div class="goal-row">
                    <strong>Personal Goal &bull;</strong> <span><?php echo !empty($resp['goal_personal']) ? htmlspecialchars($resp['goal_personal']) : 'N/A'; ?></span>
                </div>
                <div class="goal-row">
                    <strong>Competitive Exam Goal &bull;</strong> <span><?php echo !empty($resp['goal_competitive']) ? htmlspecialchars($resp['goal_competitive']) : 'N/A'; ?></span>
                </div>
            </div>

            <!-- Message to Parents -->
            <div class="text-block-group">
                <div class="text-block" style="border-left: 3px solid #0284c7; background-color: #f0f9ff;">
                    <h4 style="font-size: 0.75rem;">Message to Parents</h4>
                    <p style="font-size: 0.8rem; font-weight: 500; color: #0369a1;"><?php echo htmlspecialchars($resp['message_parents']); ?></p>
                </div>
            </div>
            


            <!-- Declaration -->
            <div class="declaration-panel">
                <div class="declaration-text">
                    <strong>Declaration:</strong> I hereby declare that the information provided by me is true to the best of my knowledge.
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.72rem; color: #64748b; font-weight: 500;">
                    <span>Signed by: <strong><?php echo htmlspecialchars($resp['declaration_name']); ?></strong></span>
                    <span>Date: <strong><?php echo date('d-m-Y', strtotime($resp['declaration_date'])); ?></strong></span>
                </div>
            </div>

            <!-- Signatures Section -->
            <div class="sign-row">
                <div class="sign-box">
                    <div class="sign-line"></div>
                    <p>Student Signature</p>
                </div>
                <div class="sign-box">
                    <div class="sign-line"></div>
                    <p>Class Teacher Signature</p>
                </div>
            </div>
            
            </div> <!-- Close report-content -->

            <!-- Footer attribution -->
            <div class="report-footer">
                <div>&copy; 2026 FacultyFeedback System: Developed by Chronosphere Robogen Ltd</div>
                <div class="logo-badge">
                    <img src="chronosphere_logo.png" alt="Chronosphere Logo">
                </div>
            </div>

        </div> <!-- Close report-page -->

    <?php endforeach; ?>

</body>
</html>
