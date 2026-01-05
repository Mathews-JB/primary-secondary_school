<?php
include('assets/config.php');

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Starting Zambian Curriculum Population...\n";

// 1. Clear existing classes and subjects (Optional - let's keep existing for now, or maybe truncate? 
// The user asked to "follow" the curriculum. It's safer to add. But to avoid duplicates, we should check or use INSERT IGNORE.
// Let's use a function to insert safely.

function addClass($conn, $class, $section, $fees) {
    // Check if exists
    $check = mysqli_query($conn, "SELECT * FROM classes WHERE class='$class' AND section='$section'");
    if (mysqli_num_rows($check) == 0) {
        $sql = "INSERT INTO classes (class, section, fees) VALUES ('$class', '$section', '$fees')";
        if (mysqli_query($conn, $sql)) {
            echo "Added Class: $class $section\n";
        } else {
            echo "Error adding class $class: " . mysqli_error($conn) . "\n";
        }
    } else {
        echo "Class $class $section already exists.\n";
    }
}

function addSubject($conn, $subject_name, $class) {
    // Check if exists
    $check = mysqli_query($conn, "SELECT * FROM subjects WHERE subject_name='$subject_name' AND class='$class'");
    if (mysqli_num_rows($check) == 0) {
        $subject_id = uniqid($class); // Generate a unique ID
        $sql = "INSERT INTO subjects (subject_id, subject_name, class) VALUES ('$subject_id', '$subject_name', '$class')";
        if (mysqli_query($conn, $sql)) {
            echo "Added Subject: $subject_name for $class\n";
        } else {
            echo "Error adding subject $subject_name: " . mysqli_error($conn) . "\n";
        }
    } else {
        echo "Subject $subject_name for $class already exists.\n";
    }
}

// --- Define Curriculum ---

// Classes: Grade 1 to 12
$grades = [];
for ($i = 1; $i <= 12; $i++) {
    $grades[] = "Grade $i";
}

// Sections: A, B, C (Standard default sections)
$sections = ['A', 'B', 'C'];

// Subjects by Level
$primary_subjects = [
    'English Language',
    'Mathematics',
    'Integrated Science',
    'Social Studies',
    'Creative and Technology Studies (CTS)',
    'Zambian Language',
    'Home Economics'
];

$junior_secondary_subjects = [
    'English Language',
    'Mathematics',
    'Integrated Science',
    'Social Studies',
    'Business Studies',
    'Computer Studies',
    'Religious Education',
    'Agricultural Science'
];

$senior_secondary_subjects = [
    'English Language',
    'Mathematics',
    'Biology',
    'Chemistry',
    'Physics',
    'Civic Education',
    'Geography',
    'History',
    'Commerce',
    'Accounts',
    'Literature in English'
];

// --- Execute Population ---

foreach ($grades as $grade) {
    // Add Classes (Sections A, B, C)
    foreach ($sections as $section) {
        addClass($conn, $grade, $section, 0); // Default fees 0
    }

    // Determine Level and Add Subjects
    // Note: Subjects are usually linked to the Class Name (e.g., "Grade 1"), not specific sections in this DB schema usually, 
    // but looking at the `subjects` table structure: `class` varchar(50).
    // Let's assume subjects are assigned to the Grade level (e.g. "Grade 1").
    
    $level_subjects = [];
    $grade_num = (int)filter_var($grade, FILTER_SANITIZE_NUMBER_INT);

    if ($grade_num >= 1 && $grade_num <= 7) {
        $level_subjects = $primary_subjects;
    } elseif ($grade_num >= 8 && $grade_num <= 9) {
        $level_subjects = $junior_secondary_subjects;
    } elseif ($grade_num >= 10 && $grade_num <= 12) {
        $level_subjects = $senior_secondary_subjects;
    }

    foreach ($level_subjects as $subject) {
        addSubject($conn, $subject, $grade);
    }
}

echo "Population Complete!\n";
?>
