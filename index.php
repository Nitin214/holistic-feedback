<?php
require_once 'db_connect.php';

if (isset($_GET['action']) && $_GET['action'] === 'check_submission') {
    header('Content-Type: application/json');
    $student_name = isset($_GET['student_name']) ? trim(htmlspecialchars($_GET['student_name'])) : '';
    $class = isset($_GET['class']) ? trim(htmlspecialchars($_GET['class'])) : '';
    $section = isset($_GET['section']) ? trim(htmlspecialchars($_GET['section'])) : '';
    $device_token = isset($_GET['device_token']) ? trim(htmlspecialchars($_GET['device_token'])) : '';

    $already_exists = false;
    $message = '';
    
    if (!empty($device_token)) {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `student_holistic_responses` WHERE device_token = ?");
        $stmt->bind_param("s", $device_token);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if ($res['count'] > 0) {
            $already_exists = true;
            $message = 'Multiple submissions from the same device are not allowed.';
        }
        $stmt->close();
    }

    if (!$already_exists && !empty($student_name) && !empty($class) && !empty($section)) {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `student_holistic_responses` WHERE student_name = ? AND class = ? AND section = ?");
        $stmt->bind_param("sss", $student_name, $class, $section);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if ($res['count'] > 0) {
            $already_exists = true;
            $message = 'A report has already been submitted under this Student Name in this class & section.';
        }
        $stmt->close();
    }

    echo json_encode(['status' => 'success', 'exists' => $already_exists, 'message' => $message]);
    exit;
}

$device_token = isset($_COOKIE['device_token']) ? $_COOKIE['device_token'] : '';
$already_submitted = false;
if (!empty($device_token)) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `student_holistic_responses` WHERE device_token = ?");
    $stmt->bind_param("s", $device_token);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if ($res['count'] > 0) {
        $already_submitted = true;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        // Apply theme immediately before rendering to avoid flash
        const savedTheme = localStorage.getItem('theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.classList.add('dark-theme');
        }
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Self-Declaration & Holistic Development Report</title>
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f0f7ff; /* Very soft light blue */
            --accent-blue: #0284c7; /* Vibrant sky/ocean blue */
            --accent-blue-glow: rgba(2, 132, 199, 0.15);
            --accent-indigo: #4f46e5;
            --accent-teal: #0d9488;
            --card-bg: rgba(255, 255, 255, 0.75);
            --card-border: rgba(147, 197, 253, 0.4);
            --text-primary: #0f172a; /* Dark slate */
            --text-secondary: #334155;
            --text-muted: #64748b;
            --input-bg: rgba(255, 255, 255, 0.9);
            --input-border: rgba(148, 163, 184, 0.3);
            --input-focus: #0284c7;
            --success: #10b981;
            --error: #ef4444;
            --glow-color: rgba(56, 189, 248, 0.2);
        }

        .dark-theme {
            --bg-color: #070d19; /* Deep blue space */
            --accent-blue: #38bdf8; /* Glowing light blue */
            --accent-blue-glow: rgba(56, 189, 248, 0.15);
            --accent-indigo: #818cf8;
            --accent-teal: #2dd4bf;
            --card-bg: rgba(15, 23, 42, 0.75);
            --card-border: rgba(56, 189, 248, 0.15);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --input-bg: rgba(255, 255, 255, 0.03);
            --input-border: rgba(255, 255, 255, 0.1);
            --input-focus: #38bdf8;
            --glow-color: rgba(56, 189, 248, 0.3);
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
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(56, 189, 248, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(79, 70, 229, 0.06) 0%, transparent 40%);
            background-attachment: fixed;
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

        .theme-toggle {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 1.25rem;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid var(--card-border);
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--accent-blue);
        }

        .nav-links a.admin-btn {
            background: linear-gradient(135deg, rgba(2, 132, 199, 0.1), rgba(79, 70, 229, 0.1));
            border: 1px solid rgba(2, 132, 199, 0.3);
            color: var(--accent-blue);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: 'Outfit', sans-serif;
        }

        .nav-links a.admin-btn:hover {
            background: linear-gradient(135deg, rgba(2, 132, 199, 0.2), rgba(79, 70, 229, 0.2));
            color: var(--text-primary);
            box-shadow: 0 0 12px var(--glow-color);
        }

        .container {
            max-width: 900px;
            width: 92%;
            margin: 2.5rem auto;
            flex-grow: 1;
        }

        /* Glassmorphism Card Container */
        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dark-theme .glass-card {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-blue), var(--accent-indigo));
        }

        .header-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .header-section img.mva-logo {
            height: 70px;
            margin-bottom: 1rem;
        }

        .header-section h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }

        .header-section h2 {
            font-size: 1.3rem;
            font-weight: 500;
            color: var(--accent-blue);
            margin-bottom: 0.25rem;
        }

        .header-section p {
            font-size: 1rem;
            color: var(--text-muted);
        }

        /* Multi-step progress bar */
        .progress-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3rem;
            position: relative;
        }

        .progress-line {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(148, 163, 184, 0.2);
            transform: translateY(-50%);
            z-index: 1;
        }

        .progress-line-active {
            position: absolute;
            top: 50%;
            left: 0;
            width: 0%;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-blue), var(--accent-indigo));
            transform: translateY(-50%);
            z-index: 2;
            transition: width 0.4s ease;
        }

        .step-node {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--bg-color);
            border: 2px solid var(--input-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            position: relative;
            z-index: 3;
            transition: all 0.3s ease;
        }

        .step-node.active {
            border-color: var(--accent-blue);
            color: #fff;
            box-shadow: 0 0 12px var(--glow-color);
            background: var(--accent-blue);
        }

        .step-node.completed {
            border-color: var(--success);
            background: var(--success);
            color: #fff;
        }

        .step-label {
            position: absolute;
            bottom: -22px;
            font-size: 0.7rem;
            white-space: nowrap;
            color: var(--text-muted);
            font-weight: 500;
            transition: color 0.3s;
        }

        .step-node.active .step-label {
            color: var(--accent-blue);
            font-weight: 600;
        }

        /* Step Panels */
        .step-panel {
            display: none;
            animation: fadeIn 0.4s ease-in-out forwards;
        }

        .step-panel.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
            border-bottom: 1px solid var(--card-border);
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .step-title i {
            color: var(--accent-blue);
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.75rem;
        }

        label.field-label {
            display: block;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        label.field-label span.required {
            color: var(--error);
        }

        .input-control {
            width: 100%;
            padding: 0.85rem 1rem;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 10px;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .input-control:focus {
            outline: none;
            border-color: var(--input-focus);
            box-shadow: 0 0 10px var(--glow-color);
        }

        /* Radio & Checkbox Styling */
        .options-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }

        @media (min-width: 600px) {
            .options-grid.grid-2 {
                grid-template-columns: 1fr 1fr;
            }
            .options-grid.grid-3 {
                grid-template-columns: 1fr 1fr 1fr;
            }
            .options-grid.grid-4 {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .option-card {
            border: 1px solid var(--input-border);
            border-radius: 10px;
            padding: 0.85rem 1.25rem;
            background: var(--input-bg);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            position: relative;
            user-select: none;
        }

        .option-card:hover {
            border-color: var(--accent-blue);
            background: rgba(2, 132, 199, 0.03);
        }

        .dark-theme .option-card:hover {
            background: rgba(56, 189, 248, 0.03);
        }

        .option-card input[type="radio"],
        .option-card input[type="checkbox"] {
            accent-color: var(--accent-blue);
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .option-card.selected {
            border-color: var(--accent-blue);
            background: rgba(2, 132, 199, 0.05);
            box-shadow: 0 0 8px var(--glow-color);
        }

        .dark-theme .option-card.selected {
            background: rgba(56, 189, 248, 0.05);
        }

        /* Expanded dynamic content container */
        .conditional-fields {
            margin-top: 1rem;
            padding-left: 1.5rem;
            border-left: 2px solid var(--accent-blue);
            display: none;
            animation: slideDown 0.3s ease-out forwards;
        }

        .conditional-fields.show {
            display: block;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Checkbox grid with 'Other' inputs */
        .checkbox-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        @media (min-width: 600px) {
            .checkbox-container.grid-2 {
                grid-template-columns: 1fr 1fr;
            }
            .checkbox-container.grid-3 {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        .other-text-input {
            margin-top: 0.5rem;
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
            border-radius: 6px;
        }

        /* Table/Matrix style for Discipline section */
        .matrix-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.5rem;
            font-size: 0.95rem;
        }

        .matrix-table th, .matrix-table td {
            padding: 0.85rem;
            border: 1px solid var(--card-border);
            text-align: center;
        }

        .matrix-table th {
            font-weight: 600;
            background: rgba(255, 255, 255, 0.05);
        }

        .matrix-table td.question-cell {
            text-align: left;
            font-weight: 500;
        }

        .matrix-table input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: var(--accent-blue);
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .matrix-table {
                display: block;
            }
            .matrix-table thead {
                display: none;
            }
            .matrix-table tbody, .matrix-table tr, .matrix-table td {
                display: block;
                width: 100%;
                text-align: left;
            }
            .matrix-table tr {
                margin-bottom: 1.5rem;
                border: 1px solid var(--card-border);
                border-radius: 8px;
                background: var(--input-bg);
            }
            .matrix-table td {
                border: none;
                padding: 0.5rem 1rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .matrix-table td.question-cell {
                background: rgba(255, 255, 255, 0.05);
                font-weight: 600;
                border-bottom: 1px solid var(--card-border);
            }
            .matrix-table td::before {
                content: attr(data-label);
                font-weight: 500;
                color: var(--text-secondary);
            }
        }

        /* Action Buttons */
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 2.5rem;
            gap: 1rem;
        }

        .btn {
            padding: 0.85rem 1.75rem;
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: 1px solid transparent;
        }

        .btn-secondary {
            background: var(--input-bg);
            color: var(--text-primary);
            border-color: var(--input-border);
        }

        .btn-secondary:hover:not(:disabled) {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent-blue);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-indigo));
            color: #fff;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.15);
        }

        .btn-primary:hover:not(:disabled) {
            box-shadow: 0 4px 20px rgba(2, 132, 199, 0.3);
            transform: translateY(-1px);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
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

        /* Loading Spinner */
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid #fff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Screen overlays (Alerts, success state) */
        .success-screen {
            text-align: center;
            padding: 3rem 1.5rem;
            display: none;
            animation: scaleUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        @keyframes scaleUp {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .success-icon {
            font-size: 4.5rem;
            color: var(--success);
            margin-bottom: 1.5rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .success-screen h2 {
            font-size: 1.75rem;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .success-screen p {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            font-size: 1.05rem;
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
            <a href="dashboard.php" class="admin-btn"><i class="fa-solid fa-lock"></i> Admin Portal</a>
            <button class="theme-toggle" id="themeBtn" title="Toggle Theme">
                <i class="fa-solid fa-moon"></i>
            </button>
        </div>
    </nav>

    <div class="container">
        <!-- Main Form Card -->
        <div class="glass-card" id="formCard">
            
            <div class="header-section">
                <img src="logo.png" class="mva-logo" alt="Macro Vision Academy Logo">
                <h2 class="font-outfit">Macro Vision Academy, Burhanpur</h2>
                <h1>Student Self-Declaration & Holistic Development Report</h1>
                <p>Parent Teacher Meeting (PTM) &bull; 18 July 2026</p>
            </div>

            <?php if ($already_submitted): ?>
                <div style="text-align: center; padding: 3rem 1rem;">
                    <i class="fa-solid fa-circle-check success-icon"></i>
                    <h2>Report Already Submitted</h2>
                    <p>A holistic development report has already been submitted from this device. Multiple submissions are not allowed.</p>
                </div>
            <?php else: ?>

                <!-- Progress Tracker -->
                <div class="progress-container">
                    <div class="progress-line"></div>
                    <div class="progress-line-active" id="progressLine"></div>
                    
                    <div class="step-node active" data-step="1">1<span class="step-label">Student Info</span></div>
                    <div class="step-node" data-step="2">2<span class="step-label">Academics</span></div>
                    <div class="step-node" data-step="3">3<span class="step-label">School Life 1</span></div>
                    <div class="step-node" data-step="4">4<span class="step-label">School Life 2</span></div>
                    <div class="step-node" data-step="5">5<span class="step-label">Discipline</span></div>
                    <div class="step-node" data-step="6">6<span class="step-label">Goals</span></div>
                    <div class="step-node" data-step="7">7<span class="step-label">Declaration</span></div>
                </div>

                <form id="holisticForm">

                    <!-- STEP 1: Student Information -->
                    <div class="step-panel active" data-step="1">
                        <div class="step-title">
                            <i class="fa-solid fa-user-graduate"></i> SECTION A: Student Information
                        </div>
                        
                        <div class="form-group">
                            <label class="field-label">Student Name <span class="required">*</span></label>
                            <input type="text" id="student_name" class="input-control" placeholder="Enter your full name" required>
                        </div>

                        <div class="options-grid grid-2">
                            <div class="form-group">
                                <label class="field-label">Class <span class="required">*</span></label>
                                <select id="class_select" class="input-control" required>
                                    <option value="" disabled selected>Select Class</option>
                                    <option value="Class 9">Class 9</option>
                                    <option value="Class 10">Class 10</option>
                                    <option value="Class 11">Class 11</option>
                                    <option value="Class 12">Class 12</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="field-label">Section <span class="required">*</span></label>
                                <select id="section_select" class="input-control" required disabled>
                                    <option value="" disabled selected>Select Class First</option>
                                </select>
                            </div>
                        </div>

                        <!-- Dynamic Stream Selection (Only for Class 11 and 12) -->
                        <div class="form-group" id="stream_group" style="display: none; margin-top: 1rem;">
                            <label class="field-label">Stream <span class="required">*</span></label>
                            <select id="stream_select" class="input-control">
                                <option value="" disabled selected>Select Stream</option>
                                <option value="Biology">Biology (Physics, Chemistry, Biology)</option>
                                <option value="Mathematics">Mathematics (Physics, Chemistry, Mathematics)</option>
                                <option value="Commerce">Commerce (Accountancy, Economics, Business Studies, English, Physical Education, CLAT, CA, IPMAT, IELTS)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="field-label">Hostel / Day Boarder <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="hostel_border" value="Hostel" required>
                                    Hostel
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="hostel_border" value="Day Boarder">
                                    Day Boarder
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Academic Habits -->
                    <div class="step-panel" data-step="2">
                        <div class="step-title">
                            <i class="fa-solid fa-book-open"></i> SECTION B: Academic Habits
                        </div>

                        <div class="form-group">
                            <label class="field-label">2. My average daily self-study is: <span class="required">*</span></label>
                            <div class="options-grid">
                                <label class="option-card">
                                    <input type="radio" name="self_study" value="Less than 1 hour" required>
                                    Less than 1 hour
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="self_study" value="1–2 hours">
                                    1–2 hours
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="self_study" value="2–4 hours">
                                    2–4 hours
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="self_study" value="More than 4 hours">
                                    More than 4 hours
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="field-label">3. I complete my homework regularly. <span class="required">*</span></label>
                            <div class="options-grid">
                                <label class="option-card">
                                    <input type="radio" name="homework_regular" value="Always" required>
                                    Always
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="homework_regular" value="Mostly">
                                    Mostly
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="homework_regular" value="Sometimes">
                                    Sometimes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="homework_regular" value="Rarely">
                                    Rarely
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="field-label">4. Subject in which I need maximum improvement (Tick all that apply) <span class="required">*</span></label>
                            <div class="checkbox-container grid-2" id="subjects_container">
                                <span style="color: var(--text-muted); font-size: 0.9rem; font-style: italic;">Select class and stream first to view subjects.</span>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: School Participation 1 -->
                    <div class="step-panel" data-step="3">
                        <div class="step-title">
                            <i class="fa-solid fa-users"></i> SECTION C: School Participation (Part 1)
                        </div>

                        <!-- Morning Assembly -->
                        <div class="form-group">
                            <label class="field-label">Morning Assembly: Did you participate in Morning Assembly? <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="morning_assembly_participation" value="Yes" required>
                                    Yes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="morning_assembly_participation" value="No">
                                    No
                                </label>
                            </div>
                            <div class="conditional-fields" id="assemblyFields">
                                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0.5rem;">
                                    <label class="field-label">Topic Presented <span class="required">*</span></label>
                                    <input type="text" id="morning_assembly_topic" class="input-control cond-required" placeholder="Enter topic name">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="field-label">Date <span class="required">*</span></label>
                                    <input type="text" id="morning_assembly_date" class="input-control cond-required" placeholder="Mention date of presentation">
                                </div>
                            </div>
                        </div>

                        <!-- Chronosphere -->
                        <div class="form-group">
                            <label class="field-label">Chronosphere: Did you visit Chronosphere this session? <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="chronosphere_visit" value="Yes" required>
                                    Yes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="chronosphere_visit" value="No">
                                    No
                                </label>
                            </div>
                            <div class="conditional-fields" id="chronosphereFields">
                                <label class="field-label" style="margin-top: 1rem;">Which courses are you learning? (Select all that apply)</label>
                                <div class="checkbox-container grid-2" style="margin-top: 0.5rem;">
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="Python"> Python</label>
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="AI & Machine Learning"> AI & ML</label>
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="Robotics"> Robotics</label>
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="Graphic Designing"> Graphic Designing</label>
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="Web Development"> Web Development</label>
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="App Development"> App Development</label>
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="Game Development"> Game Development</label>
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="Video Editing"> Video Editing</label>
                                    <label class="option-card"><input type="checkbox" name="chronosphere_courses[]" value="Coding Fundamentals"> Coding Fundamentals</label>
                                    <div style="grid-column: 1 / -1; margin-top: 0.5rem;">
                                        <label class="field-label">Other Course</label>
                                        <input type="text" id="chronosphere_other" class="input-control other-text-input" placeholder="Please specify if other course">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sports -->
                        <div class="form-group">
                            <label class="field-label">Sports: Do you regularly play sports? <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="sports_regular" value="Yes" required>
                                    Yes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="sports_regular" value="No">
                                    No
                                </label>
                            </div>
                            <div class="conditional-fields" id="sportsFields">
                                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                                    <label class="field-label">Which Sports? <span class="required">*</span></label>
                                    <input type="text" id="sports_names" class="input-control cond-required" placeholder="Mention sport names (e.g. Cricket, Football)">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="field-label">Brain Booster Sessions: Number of Brain Booster Sessions attended (Manju Ma'am) <span class="required">*</span></label>
                            <input type="number" id="brain_booster_sessions" class="input-control" min="0" placeholder="e.g. 5" required>
                        </div>

                        <!-- Zenith Circle -->
                        <div class="form-group">
                            <label class="field-label">Zenith Circle Participation <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="zenith_participation" value="Yes" required>
                                    Yes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="zenith_participation" value="No">
                                    No
                                </label>
                            </div>
                            <div class="conditional-fields" id="zenithFields">
                                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                                    <label class="field-label">Role Played <span class="required">*</span></label>
                                    <input type="text" id="zenith_role" class="input-control cond-required" placeholder="Enter your role details">
                                </div>
                            </div>
                        </div>

                        <!-- Astra Nexus -->
                        <div class="form-group">
                            <label class="field-label">Astra Nexus <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="astra_nexus" value="Yes" required>
                                    Yes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="astra_nexus" value="No">
                                    No
                                </label>
                            </div>
                            <div class="conditional-fields" id="astraFields">
                                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                                    <label class="field-label">Activity <span class="required">*</span></label>
                                    <input type="text" id="astra_nexus_activity" class="input-control cond-required" placeholder="Describe the activity you participated in">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: School Participation 2 -->
                    <div class="step-panel" data-step="4">
                        <div class="step-title">
                            <i class="fa-solid fa-microphone"></i> SECTION C: School Participation (Part 2)
                        </div>

                        <!-- Darbar Sessions -->
                        <div class="form-group">
                            <label class="field-label">Darbar Sessions: Number of Darbar Sessions attended <span class="required">*</span></label>
                            <input type="number" id="darbar_sessions" class="input-control" min="0" placeholder="e.g. 3" required>
                        </div>

                        <!-- Workshops / Seminars -->
                        <div class="form-group">
                            <div class="options-grid grid-2" style="margin-bottom: 1rem;">
                                <div>
                                    <label class="field-label">Workshops/Seminars: Number attended <span class="required">*</span></label>
                                    <input type="number" id="workshops_attended" class="input-control" min="0" placeholder="e.g. 2" required>
                                </div>
                            </div>
                            <div>
                                <label class="field-label">Mention Topics <span class="required">*</span></label>
                                <textarea id="workshops_topics" class="input-control" rows="2" placeholder="Mention the topics of workshops attended" required></textarea>
                            </div>
                        </div>

                        <!-- MCU Participation -->
                        <div class="form-group">
                            <label class="field-label">MCU Participation <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="mcu_participation" value="Yes" required>
                                    Yes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="mcu_participation" value="No">
                                    No
                                </label>
                            </div>
                            <div class="conditional-fields" id="mcuFields">
                                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                                    <label class="field-label">Event Name <span class="required">*</span></label>
                                    <input type="text" id="mcu_event_name" class="input-control cond-required" placeholder="Enter event name">
                                </div>
                            </div>
                        </div>

                        <!-- MVMUN Participation -->
                        <div class="form-group">
                            <label class="field-label">MVMUN Participation <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="mvmun_participation" value="Yes" required>
                                    Yes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="mvmun_participation" value="No">
                                    No
                                </label>
                            </div>
                            <div class="conditional-fields" id="mvmunFields">
                                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                                    <label class="field-label">Committee <span class="required">*</span></label>
                                    <input type="text" id="mvmun_committee" class="input-control cond-required" placeholder="Enter MVMUN Committee/Agenda details">
                                </div>
                            </div>
                        </div>

                        <!-- Other Activities -->
                        <div class="form-group">
                            <label class="field-label">Other Activities: Have you participated in any other activity? <span class="required">*</span></label>
                            <div class="options-grid grid-2">
                                <label class="option-card">
                                    <input type="radio" name="other_activity" value="Yes" required>
                                    Yes
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="other_activity" value="No">
                                    No
                                </label>
                            </div>
                            <div class="conditional-fields" id="otherActivityFields">
                                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                                    <label class="field-label">Please mention <span class="required">*</span></label>
                                    <textarea id="other_activity_mention" class="input-control cond-required" rows="2" placeholder="List other activities you participated in"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 5: Leadership & Discipline -->
                    <div class="step-panel" data-step="5">
                        <div class="step-title">
                            <i class="fa-solid fa-shield-halved"></i> SECTION D & F: Leadership & Discipline
                        </div>

                        <!-- Section D -->
                        <div class="form-group">
                            <label class="field-label">SECTION D: Leadership & Responsibility (Tick all that apply) <span class="required">*</span></label>
                            <div class="checkbox-container grid-2" style="margin-top: 0.5rem;">
                                <label class="option-card"><input type="checkbox" name="leadership_roles[]" value="Class Monitor"> Class Monitor</label>
                                <label class="option-card"><input type="checkbox" name="leadership_roles[]" value="Discipline Committee"> Discipline Committee</label>
                                <label class="option-card"><input type="checkbox" name="leadership_roles[]" value="Event Volunteer"> Event Volunteer</label>
                                <label class="option-card"><input type="checkbox" name="leadership_roles[]" value="House Captain"> House Captain</label>
                                <label class="option-card"><input type="checkbox" name="leadership_roles[]" value="Sports Captain"> Sports Captain</label>
                                <label class="option-card"><input type="checkbox" name="leadership_roles[]" value="Club Member"> Club Member</label>
                                <label class="option-card"><input type="checkbox" name="leadership_roles[]" value="Team Leader"> Team Leader</label>
                                <div style="grid-column: 1 / -1; margin-top: 0.5rem;">
                                    <label class="field-label">Other Role</label>
                                    <input type="text" id="leadership_other" class="input-control other-text-input" placeholder="Specify if other responsibility">
                                </div>
                            </div>
                        </div>

                        <!-- Section F -->
                        <div class="form-group" style="margin-top: 2rem;">
                            <label class="field-label">SECTION F: Discipline (Evaluate your alignment) <span class="required">*</span></label>
                            <table class="matrix-table">
                                <thead>
                                    <tr>
                                        <th style="text-align: left; width: 40%;">Parameter</th>
                                        <th>Strongly Agree</th>
                                        <th>Agree</th>
                                        <th>Sometimes</th>
                                        <th>Need Improvement</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="question-cell">I follow school rules.</td>
                                        <td data-label="Strongly Agree"><input type="radio" name="discipline_rules" value="Strongly Agree" required></td>
                                        <td data-label="Agree"><input type="radio" name="discipline_rules" value="Agree"></td>
                                        <td data-label="Sometimes"><input type="radio" name="discipline_rules" value="Sometimes"></td>
                                        <td data-label="Need Improvement"><input type="radio" name="discipline_rules" value="Need Improvement"></td>
                                    </tr>
                                    <tr>
                                        <td class="question-cell">I maintain proper uniform.</td>
                                        <td data-label="Strongly Agree"><input type="radio" name="discipline_uniform" value="Strongly Agree" required></td>
                                        <td data-label="Agree"><input type="radio" name="discipline_uniform" value="Agree"></td>
                                        <td data-label="Sometimes"><input type="radio" name="discipline_uniform" value="Sometimes"></td>
                                        <td data-label="Need Improvement"><input type="radio" name="discipline_uniform" value="Need Improvement"></td>
                                    </tr>
                                    <tr>
                                        <td class="question-cell">I respect teachers and classmates.</td>
                                        <td data-label="Strongly Agree"><input type="radio" name="discipline_respect" value="Strongly Agree" required></td>
                                        <td data-label="Agree"><input type="radio" name="discipline_respect" value="Agree"></td>
                                        <td data-label="Sometimes"><input type="radio" name="discipline_respect" value="Sometimes"></td>
                                        <td data-label="Need Improvement"><input type="radio" name="discipline_respect" value="Need Improvement"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- STEP 6: Personal Growth & Goals -->
                    <div class="step-panel" data-step="6">
                        <div class="step-title">
                            <i class="fa-solid fa-chart-line"></i> SECTION G & J: Personal Growth & Goals
                        </div>

                        <!-- Section G -->
                        <div class="form-group">
                            <label class="field-label">SECTION G: This session I have improved in (Tick all that apply) <span class="required">*</span></label>
                            <div class="checkbox-container grid-2" style="margin-top: 0.5rem;">
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Confidence"> Confidence</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Communication"> Communication</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Public Speaking"> Public Speaking</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Leadership"> Leadership</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Discipline"> Discipline</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Time Management"> Time Management</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Teamwork"> Teamwork</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Problem Solving"> Problem Solving</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Critical Thinking"> Critical Thinking</label>
                                <label class="option-card"><input type="checkbox" name="personal_growth[]" value="Creativity"> Creativity</label>
                            </div>
                        </div>

                        <!-- Section J -->
                        <div class="form-group" style="margin-top: 2rem;">
                            <label class="field-label" style="font-size: 1.1rem; border-bottom: 1px solid var(--card-border); padding-bottom: 0.25rem; margin-bottom: 1rem;">SECTION J: My Goals <span class="required">*</span></label>
                            
                            <div class="form-group">
                                <label class="field-label">My Academic Goal <span class="required">*</span></label>
                                <textarea id="goal_academic" class="input-control" rows="2" placeholder="Describe your academic targets..." required></textarea>
                            </div>

                            <div class="form-group">
                                <label class="field-label">My Personal Goal <span class="required">*</span></label>
                                <textarea id="goal_personal" class="input-control" rows="2" placeholder="Describe your personal targets..." required></textarea>
                            </div>

                            <div class="form-group">
                                <label class="field-label">My Competitive Exam Goal <span class="required">*</span></label>
                                <textarea id="goal_competitive" class="input-control" rows="2" placeholder="Describe your competitive exam targets (e.g. JEE, NEET, Olympiads)..." required></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 7: Declaration -->
                    <div class="step-panel" data-step="7">
                        <div class="step-title">
                            <i class="fa-solid fa-signature"></i> SECTION K & L: Message & Student Declaration
                        </div>

                        <!-- Section K -->
                        <div class="form-group">
                            <label class="field-label">SECTION K: Message to Parents <span class="required">*</span></label>
                            <textarea id="message_parents" class="input-control" rows="3" placeholder="Write one message you want your parents to know." required></textarea>
                        </div>

                        <!-- Section L -->
                        <div class="form-group" style="margin-top: 2rem; border-top: 1px dashed var(--card-border); padding-top: 1.5rem;">
                            <label class="field-label" style="font-size: 1.1rem; margin-bottom: 1rem;">SECTION L: Student Declaration</label>
                            
                            <label class="option-card" style="align-items: flex-start; padding: 1rem; margin-bottom: 1.5rem;">
                                <input type="checkbox" id="student_declaration" value="Yes" style="margin-top: 0.2rem;" required>
                                <span>I hereby declare that the information provided by me is true to the best of my knowledge. <span class="required">*</span></span>
                            </label>

                            <div class="options-grid grid-2">
                                <div class="form-group">
                                    <label class="field-label">Student Name <span class="required">*</span></label>
                                    <input type="text" id="declaration_name" class="input-control" placeholder="Type your full name to sign" required>
                                </div>
                                <div class="form-group">
                                    <label class="field-label">Date <span class="required">*</span></label>
                                    <input type="date" id="declaration_date" class="input-control" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="button-group">
                        <button type="button" class="btn btn-secondary" id="prevBtn" disabled>
                            <i class="fa-solid fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn btn-primary" id="nextBtn">
                            Next <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>

                </form>
            <?php endif; ?>

        </div>

        <!-- Success Screen -->
        <div class="glass-card success-screen" id="successCard">
            <i class="fa-solid fa-circle-check success-icon"></i>
            <h2>Report Submitted Successfully!</h2>
            <p>Thank you for submitting your holistic development report. Your responses have been safely saved for the Parent Teacher Meeting (PTM).</p>
        </div>
    </div>

    <footer>
        <div>&copy; 2026 FacultyFeedback System: Developed by Chronosphere Robogen Ltd</div>
        <div class="logo-badge">
            <img src="chronosphere_logo.png" alt="Chronosphere Logo">
        </div>
    </footer>

    <script>
        // Class & Section dropdown data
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

        // Set initial icon on page load
        if (document.documentElement.classList.contains('dark-theme')) {
            themeBtn.innerHTML = '<i class="fa-solid fa-sun"></i>';
        } else {
            themeBtn.innerHTML = '<i class="fa-solid fa-moon"></i>';
        }

        // Dropdown dynamic load
        const classSelect = document.getElementById('class_select');
        const sectionSelect = document.getElementById('section_select');
        const streamSelect = document.getElementById('stream_select');
        
        if (classSelect) {
            classSelect.addEventListener('change', function() {
                const selectedClass = this.value;
                sectionSelect.innerHTML = '<option value="" disabled selected>Select Section</option>';
                
                if (classSections[selectedClass]) {
                    classSections[selectedClass].forEach(sec => {
                        const opt = document.createElement('option');
                        opt.value = sec;
                        opt.textContent = sec;
                        sectionSelect.appendChild(opt);
                    });
                    sectionSelect.disabled = false;
                } else {
                    sectionSelect.disabled = true;
                }

                // Show/hide stream selection based on class
                const streamGroup = document.getElementById('stream_group');
                if (selectedClass === 'Class 11' || selectedClass === 'Class 12') {
                    streamGroup.style.display = '';
                    streamSelect.required = true;
                    streamSelect.value = '';
                } else {
                    streamGroup.style.display = 'none';
                    streamSelect.required = false;
                    streamSelect.value = '';
                }

                // Dynamically populate subjects in step 2
                updateSubjects();
            });
        }

        if (streamSelect) {
            streamSelect.addEventListener('change', function() {
                updateSubjects();
            });
        }

        // Generate checkboxes dynamically based on Class and Stream selection
        function updateSubjects() {
            const classVal = classSelect.value;
            const streamVal = streamSelect.value;
            const container = document.getElementById('subjects_container');
            if (!container) return;
            
            container.innerHTML = '';
            
            let subjects = [];
            
            if (classVal === 'Class 9' || classVal === 'Class 10') {
                subjects = [
                    'Hindi',
                    'English',
                    'Maths',
                    'Science (Physics,Chemistry and Biology)',
                    'Social Science',
                    'No Problem'
                ];
            } else if (classVal === 'Class 11' || classVal === 'Class 12') {
                if (streamVal === 'Biology') {
                    subjects = ['Physics', 'Chemistry', 'Biology', 'No Problem'];
                } else if (streamVal === 'Mathematics') {
                    subjects = ['Physics', 'Chemistry', 'Mathematics', 'No Problem'];
                } else if (streamVal === 'Commerce') {
                    subjects = [
                        'Accountancy',
                        'Economics',
                        'Business studies',
                        'English',
                        'Physical Education',
                        'CLAT',
                        'CA',
                        'IPMAT',
                        'IELTS',
                        'No Problem'
                    ];
                }
            }
            
            if (subjects.length === 0) {
                container.innerHTML = '<span style="color: var(--text-muted); font-size: 0.9rem; font-style: italic;">Select class and stream first to view subjects.</span>';
                return;
            }
            
            subjects.forEach(sub => {
                const label = document.createElement('label');
                label.className = 'option-card';
                
                const input = document.createElement('input');
                input.type = 'checkbox';
                input.name = 'improvement_subjects[]';
                input.value = sub;
                
                // Mutual exclusion logic for "No Problem"
                input.addEventListener('change', function() {
                    if (this.value === 'No Problem' && this.checked) {
                        container.querySelectorAll('input[name="improvement_subjects[]"]').forEach(cb => {
                            if (cb.value !== 'No Problem') cb.checked = false;
                        });
                    } else if (this.value !== 'No Problem' && this.checked) {
                        container.querySelectorAll('input[name="improvement_subjects[]"]').forEach(cb => {
                            if (cb.value === 'No Problem') cb.checked = false;
                        });
                    }
                });
                
                label.appendChild(input);
                label.appendChild(document.createTextNode(' ' + sub));
                container.appendChild(label);
            });
        }

        // Initialize subjects list on load
        document.addEventListener('DOMContentLoaded', function() {
            updateSubjects();
        });

        // Setup Device Token
        function getDeviceToken() {
            let token = localStorage.getItem('device_token');
            if (!token) {
                token = 'dev_' + Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
                localStorage.setItem('device_token', token);
            }
            
            // Sync with cookie
            const match = document.cookie.match(/(^|;)\s*device_token\s*=\s*([^;]+)/);
            if (!match) {
                const date = new Date();
                date.setTime(date.getTime() + (365 * 24 * 60 * 60 * 1000));
                document.cookie = "device_token=" + token + "; expires=" + date.toUTCString() + "; path=/; SameSite=Lax";
            }
            return token;
        }
        getDeviceToken();

        // Option cards selection effects
        document.querySelectorAll('.option-card').forEach(card => {
            const input = card.querySelector('input');
            if (input) {
                // Initial selection state
                if (input.checked) card.classList.add('selected');

                input.addEventListener('change', () => {
                    if (input.type === 'radio') {
                        // Clear siblings selection
                        const groupName = input.name;
                        document.querySelectorAll(`input[name="${groupName}"]`).forEach(sib => {
                            sib.closest('.option-card').classList.remove('selected');
                        });
                        card.classList.add('selected');
                    } else {
                        // Checkbox
                        if (input.checked) {
                            card.classList.add('selected');
                        } else {
                            card.classList.remove('selected');
                        }
                    }
                });
            }
        });

        // Setup conditional fields
        const setupConditional = (radioName, targetId) => {
            const radios = document.querySelectorAll(`input[name="${radioName}"]`);
            const target = document.getElementById(targetId);
            
            if (radios.length && target) {
                radios.forEach(radio => {
                    radio.addEventListener('change', () => {
                        const activeVal = document.querySelector(`input[name="${radioName}"]:checked`).value;
                        if (activeVal === 'Yes') {
                            target.classList.add('show');
                            target.querySelectorAll('.cond-required').forEach(inp => inp.setAttribute('required', ''));
                        } else {
                            target.classList.remove('show');
                            target.querySelectorAll('input, textarea').forEach(inp => {
                                inp.removeAttribute('required');
                                if (inp.type === 'text' || inp.tagName === 'TEXTAREA') inp.value = '';
                                else if (inp.type === 'checkbox') inp.checked = false;
                            });
                            // Remove selection class on nested checkboxes
                            target.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
                        }
                    });
                });
            }
        };

        setupConditional('morning_assembly_participation', 'assemblyFields');
        setupConditional('chronosphere_visit', 'chronosphereFields');
        setupConditional('sports_regular', 'sportsFields');
        setupConditional('zenith_participation', 'zenithFields');
        setupConditional('astra_nexus', 'astraFields');
        setupConditional('mcu_participation', 'mcuFields');
        setupConditional('mvmun_participation', 'mvmunFields');
        setupConditional('other_activity', 'otherActivityFields');

        // Form wizard logic
        let currentStep = 1;
        const totalSteps = 7;
        const formCard = document.getElementById('formCard');
        const successCard = document.getElementById('successCard');
        
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        const updateWizard = () => {
            // Update active panel
            document.querySelectorAll('.step-panel').forEach(panel => {
                panel.classList.remove('active');
            });
            document.querySelector(`.step-panel[data-step="${currentStep}"]`).classList.add('active');

            // Update step nodes
            document.querySelectorAll('.step-node').forEach(node => {
                const nodeStep = parseInt(node.getAttribute('data-step'));
                node.classList.remove('active', 'completed');
                if (nodeStep === currentStep) {
                    node.classList.add('active');
                } else if (nodeStep < currentStep) {
                    node.classList.add('completed');
                }
            });

            // Update progress line
            const progressPercent = ((currentStep - 1) / (totalSteps - 1)) * 100;
            const progressLine = document.getElementById('progressLine');
            if (progressLine) progressLine.style.width = `${progressPercent}%`;

            // Update buttons
            if (currentStep === 1) {
                prevBtn.disabled = true;
            } else {
                prevBtn.disabled = false;
            }

            if (currentStep === totalSteps) {
                nextBtn.innerHTML = 'Submit Declaration <i class="fa-solid fa-circle-check"></i>';
            } else {
                nextBtn.innerHTML = 'Next <i class="fa-solid fa-arrow-right"></i>';
            }
            
            // Scroll to card top
            window.scrollTo({
                top: formCard.offsetTop - 100,
                behavior: 'smooth'
            });
        };

        const validateStep = (step) => {
            const panel = document.querySelector(`.step-panel[data-step="${step}"]`);
            const inputs = panel.querySelectorAll('[required]');
            let isValid = true;

            inputs.forEach(inp => {
                if (inp.type === 'radio') {
                    // Check if radio group has a selection
                    const name = inp.name;
                    const groupChecked = panel.querySelector(`input[name="${name}"]:checked`);
                    if (!groupChecked) {
                        isValid = false;
                        const parent = inp.closest('.form-group');
                        if (parent) parent.style.borderLeft = '2px solid var(--error)';
                    } else {
                        const parent = inp.closest('.form-group');
                        if (parent) parent.style.borderLeft = 'none';
                    }
                } else if (inp.type === 'checkbox') {
                    if (inp.id === 'student_declaration') {
                        if (!inp.checked) {
                            isValid = false;
                            inp.closest('.option-card').style.borderColor = 'var(--error)';
                        } else {
                            inp.closest('.option-card').style.borderColor = 'var(--accent-blue)';
                        }
                    }
                } else {
                    if (!inp.value.trim()) {
                        isValid = false;
                        inp.style.borderColor = 'var(--error)';
                    } else {
                        inp.style.borderColor = 'var(--input-border)';
                    }
                }
            });

            // Special checks
            if (step === 1) {
                const name = document.getElementById('student_name').value.trim();
                const cls = classSelect.value;
                const sec = sectionSelect.value;
                const streamVal = streamSelect.value;
                if (!name || !cls || !sec) {
                    isValid = false;
                }
                if ((cls === 'Class 11' || cls === 'Class 12') && !streamVal) {
                    isValid = false;
                    streamSelect.style.borderColor = 'var(--error)';
                } else {
                    streamSelect.style.borderColor = 'var(--input-border)';
                }
            } else if (step === 2) {
                // Check if at least one checkbox is checked for improvement subjects
                const checkboxes = panel.querySelectorAll('input[name="improvement_subjects[]"]:checked');
                if (checkboxes.length === 0) {
                    isValid = false;
                    alert('Please select at least one subject in which you need maximum improvement.');
                }
            } else if (step === 3) {
                // Verify that if Chronosphere is Yes, they selected at least one course or filled in other course
                const chronosphereVisit = document.querySelector('input[name="chronosphere_visit"]:checked');
                if (chronosphereVisit && chronosphereVisit.value === 'Yes') {
                    const checkboxes = panel.querySelectorAll('input[name="chronosphere_courses[]"]:checked');
                    const otherInput = document.getElementById('chronosphere_other').value.trim();
                    if (checkboxes.length === 0 && !otherInput) {
                        isValid = false;
                        alert('Please select at least one Chronosphere course or specify in the "Other" field.');
                    }
                }
            } else if (step === 5) {
                // Check if at least one checkbox is checked for leadership roles, or leadership_other is filled
                const checkboxes = panel.querySelectorAll('input[name="leadership_roles[]"]:checked');
                const otherInput = document.getElementById('leadership_other').value.trim();
                if (checkboxes.length === 0 && !otherInput) {
                    isValid = false;
                    alert('Please select at least one responsibility/role in Section D or specify in the "Other Role" field.');
                }
            } else if (step === 6) {
                // Check if at least one checkbox is checked for personal growth (Section G)
                const checkboxes = panel.querySelectorAll('input[name="personal_growth[]"]:checked');
                if (checkboxes.length === 0) {
                    isValid = false;
                    alert('Please select at least one attribute you have improved in (Section G).');
                }
                
                // Double check J goals textareas
                const goalAcad = document.getElementById('goal_academic').value.trim();
                const goalPers = document.getElementById('goal_personal').value.trim();
                const goalComp = document.getElementById('goal_competitive').value.trim();
                if (!goalAcad || !goalPers || !goalComp) {
                    isValid = false;
                    alert('Please enter all three goals in Section J: My Goals.');
                }
            }

            return isValid;
        };

        if (nextBtn) {
            nextBtn.addEventListener('click', async () => {
                if (!validateStep(currentStep)) {
                    // Force focus/styles
                    const panel = document.querySelector(`.step-panel[data-step="${currentStep}"]`);
                    const emptyReq = panel.querySelector('[required]:placeholder-shown');
                    if (emptyReq) emptyReq.focus();
                    return;
                }

                // If step 1, check double submission via Name + Class + Section in background
                if (currentStep === 1) {
                    nextBtn.disabled = true;
                    nextBtn.innerHTML = 'Validating... <div class="spinner"></div>';
                    
                    const name = document.getElementById('student_name').value.trim();
                    const cls = classSelect.value;
                    const sec = sectionSelect.value;
                    const token = getDeviceToken();

                    try {
                        const response = await fetch(`index.php?action=check_submission&student_name=${encodeURIComponent(name)}&class=${encodeURIComponent(cls)}&section=${encodeURIComponent(sec)}&device_token=${encodeURIComponent(token)}`);
                        const checkData = await response.json();
                        
                        if (checkData.exists) {
                            alert(checkData.message);
                            nextBtn.disabled = false;
                            nextBtn.innerHTML = 'Next <i class="fa-solid fa-arrow-right"></i>';
                            return;
                        }
                    } catch (e) {
                        console.error('Validation error:', e);
                    }
                    
                    nextBtn.disabled = false;
                    nextBtn.innerHTML = 'Next <i class="fa-solid fa-arrow-right"></i>';
                }

                if (currentStep < totalSteps) {
                    currentStep++;
                    updateWizard();
                } else {
                    // Final Submit
                    submitForm();
                }
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                if (currentStep > 1) {
                    currentStep--;
                    updateWizard();
                }
            });
        }

        const submitForm = async () => {
            nextBtn.disabled = true;
            nextBtn.innerHTML = 'Submitting... <div class="spinner"></div>';

            // Gather inputs
            const improvement_subjects = Array.from(document.querySelectorAll('input[name="improvement_subjects[]"]:checked')).map(c => c.value);
            
            // Gather Chronosphere courses
            const chronosphere_courses = Array.from(document.querySelectorAll('input[name="chronosphere_courses[]"]:checked')).map(c => c.value);
            const chronosphere_other = document.getElementById('chronosphere_other').value.trim();
            if (chronosphere_other) {
                chronosphere_courses.push("Other: " + chronosphere_other);
            }

            // Gather Leadership Roles
            const leadership_roles = Array.from(document.querySelectorAll('input[name="leadership_roles[]"]:checked')).map(c => c.value);
            const leadership_other = document.getElementById('leadership_other').value.trim();
            if (leadership_other) {
                leadership_roles.push("Other: " + leadership_other);
            }

            // Gather Personal Growth
            const personal_growth = Array.from(document.querySelectorAll('input[name="personal_growth[]"]:checked')).map(c => c.value);

            // Fetch active radio values helper
            const getRadioVal = (name) => {
                const checkedEl = document.querySelector(`input[name="${name}"]:checked`);
                return checkedEl ? checkedEl.value : '';
            };

            const payload = {
                student_name: document.getElementById('student_name').value.trim(),
                class: classSelect.value,
                stream: streamSelect.value,
                section: sectionSelect.value,
                hostel_border: getRadioVal('hostel_border'),
                self_study: getRadioVal('self_study'),
                homework_regular: getRadioVal('homework_regular'),
                improvement_subjects: improvement_subjects,

                morning_assembly_participation: getRadioVal('morning_assembly_participation'),
                morning_assembly_topic: document.getElementById('morning_assembly_topic').value.trim(),
                morning_assembly_date: document.getElementById('morning_assembly_date').value.trim(),

                chronosphere_visit: getRadioVal('chronosphere_visit'),
                chronosphere_courses: chronosphere_courses,

                sports_regular: getRadioVal('sports_regular'),
                sports_names: document.getElementById('sports_names').value.trim(),

                brain_booster_sessions: document.getElementById('brain_booster_sessions').value.trim(),

                zenith_participation: getRadioVal('zenith_participation'),
                zenith_role: document.getElementById('zenith_role').value.trim(),

                astra_nexus: getRadioVal('astra_nexus'),
                astra_nexus_activity: document.getElementById('astra_nexus_activity').value.trim(),

                darbar_sessions: document.getElementById('darbar_sessions').value.trim(),
                workshops_attended: document.getElementById('workshops_attended').value.trim(),
                workshops_topics: document.getElementById('workshops_topics').value.trim(),

                mcu_participation: getRadioVal('mcu_participation'),
                mcu_event_name: document.getElementById('mcu_event_name').value.trim(),

                mvmun_participation: getRadioVal('mvmun_participation'),
                mvmun_committee: document.getElementById('mvmun_committee').value.trim(),

                other_activity: getRadioVal('other_activity'),
                other_activity_mention: document.getElementById('other_activity_mention').value.trim(),

                leadership_roles: leadership_roles,

                discipline_rules: getRadioVal('discipline_rules'),
                discipline_uniform: getRadioVal('discipline_uniform'),
                discipline_respect: getRadioVal('discipline_respect'),

                personal_growth: personal_growth,

                goal_academic: document.getElementById('goal_academic').value.trim(),
                goal_personal: document.getElementById('goal_personal').value.trim(),
                goal_competitive: document.getElementById('goal_competitive').value.trim(),

                message_parents: document.getElementById('message_parents').value.trim(),

                student_declaration: document.getElementById('student_declaration').checked ? 'Yes' : 'No',
                declaration_name: document.getElementById('declaration_name').value.trim(),
                declaration_date: document.getElementById('declaration_date').value.trim(),
                
                device_token: getDeviceToken()
            };

            try {
                const response = await fetch('submit.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    // Clear cookie token and localstorage just in case they want a fresh run later,
                    // but wait! We keep it so they can't double-submit.
                    
                    formCard.style.display = 'none';
                    successCard.style.display = 'block';
                } else {
                    alert('Submission failed: ' + result.message);
                    nextBtn.disabled = false;
                    nextBtn.innerHTML = 'Submit Declaration <i class="fa-solid fa-circle-check"></i>';
                }
            } catch (err) {
                console.error(err);
                alert('An error occurred during submission. Please try again.');
                nextBtn.disabled = false;
                nextBtn.innerHTML = 'Submit Declaration <i class="fa-solid fa-circle-check"></i>';
            }
        };
    </script>
</body>
</html>
