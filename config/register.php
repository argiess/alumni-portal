<?php
include("db.php");

$errors = [];
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect form data
    $username     = $_POST['username'];
    $email        = $_POST['email'];
    $password     = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];
    $fname        = $_POST['first_name'];
    $lname        = $_POST['last_name'];
    $suffix        = $_POST['suffix'];
    $gender       = $_POST['gender'];
    $bday         = $_POST['bday'];
    $civil_status = $_POST['civil_status'];
    $citizenship  = $_POST['citizenship'];
    $city         = $_POST['city'];
    $contact      = $_POST['contact'];
    $student_id   = $_POST['student_id'];
    $department   = $_POST['departments'];  // Example: 'CITCS'
    $course       = $_POST['courses'];      // Example: 'BSIT'
    $year_grad    = $_POST['year_grad'];
    // $job_title    = $_POST['job_title'];
    $job_title = isset($_POST['job_title']) && $_POST['job_title'] !== '' ? $_POST['job_title'] : null;
    // $job_title = isset($_POST['job_title']) && trim($_POST['job_title']) !== '' ? trim($_POST['job_title']) : '';
    $company = $_POST['company'];
    $employment_status = $_POST['employment_status'];

    // Validate passwords
    if ($password !== $confirm_pass) {
        $errors[] = "Passwords do not match.";
    }

    // Handle image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $profile_image = basename($_FILES['profile_image']['name']);
        $target_dir = "../img/alumni/";
        $target_file = $target_dir . $profile_image;
        move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file);
    } else {
        $profile_image = null;
    }

    


    // Look up department ID and course ID from database
    $dept_query = $conn->prepare("SELECT id FROM departments WHERE dept_name = ?");
    $dept_query->bind_param("s", $department);
    $dept_query->execute();
    $dept_result = $dept_query->get_result();
    $dept_row = $dept_result->fetch_assoc();
    $department_id = $dept_row['id'] ?? null;

    $course_query = $conn->prepare("SELECT id FROM courses WHERE course_name = ?");
    $course_query->bind_param("s", $course);
    $course_query->execute();
    $course_result = $course_query->get_result();
    $course_row = $course_result->fetch_assoc();
    $course_id = $course_row['id'] ?? null;

    if (!$department_id || !$course_id) {
        $errors[] = "Invalid department or course selection.";
    }

    $account_status = 'Pending';

    // Insert data
    if (empty($errors)) {
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO alumni_acc 
        (username, email, password, first_name, last_name, suffix, gender, bday, civil_status, citizenship, city, contact, student_id, department_id, course_id, year_grad, job_title, company, employment_status, profile_image, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("sssssssssssssiiisssss", 
        $username, $email, $hashed_pass, $fname, $lname, $suffix, $gender, $bday, $civil_status, $citizenship, $city, $contact, $student_id, $department_id, $course_id, $year_grad, $job_title, $company, 
        $employment_status, $profile_image, $account_status);

        if ($stmt->execute()) {
            echo "<script>
                alert('Your account request has been submitted. You will receive an email after verification.');
                window.location.href = '../signup.php';
            </script>";
        } else {
            echo "Database Error: " . $stmt->error;
        }
    } else {
        foreach ($errors as $error) {
            echo "<p class='error'>$error</p>";
        }
    }
}
?>