<?php
session_start();
include("./db.php");

if (isset($_POST['update'])) {
    $acc_id = $_POST['acc_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $suffix = $_POST['suffix'];
    $gender = $_POST['gender'];
    $bday = $_POST['bday'];
    $civil_status = $_POST['civil_status'];
    $citizenship = $_POST['citizenship'];
    $city = $_POST['city'];
    $contact = $_POST['contact'];
    $year_grad = $_POST['year_grad'];
    $job_title = $_POST['job_title'];
    $company = $_POST['company'];
    $employment_status = $_POST['employment_status'];

    // Handle image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != "") {
        $image = $_FILES['profile_image']['name'];
        $target = "../img/alumni/" . basename($image);
        move_uploaded_file($_FILES['profile_image']['tmp_name'], $target);

        $stmt = $conn->prepare("
            UPDATE alumni_acc SET 
                first_name = ?, 
                last_name = ?, 
                email = ?, 
                suffix = ?, 
                gender = ?, 
                bday = ?, 
                civil_status = ?, 
                citizenship = ?, 
                city = ?, 
                contact = ?, 
                year_grad = ?, 
                job_title = ?, 
                company = ?, 
                employment_status = ?, 
                profile_image = ?
            WHERE acc_id = ?
        ");
        $stmt->bind_param(
            "sssssssssssssssi", 
            $first_name, $last_name, $email, $suffix, $gender, $bday, $civil_status, $citizenship, 
            $city, $contact, $year_grad, $job_title, $company, $employment_status, $image, $acc_id
        );
    } else {
        $stmt = $conn->prepare("
            UPDATE alumni_acc SET 
                first_name = ?, 
                last_name = ?, 
                email = ?, 
                suffix = ?, 
                gender = ?, 
                bday = ?, 
                civil_status = ?, 
                citizenship = ?, 
                city = ?, 
                contact = ?, 
                year_grad = ?, 
                job_title = ?, 
                company = ?, 
                employment_status = ?
            WHERE acc_id = ?
        ");
        $stmt->bind_param(
            "ssssssssssssssi", 
            $first_name, $last_name, $email, $suffix, $gender, $bday, $civil_status, $citizenship, 
            $city, $contact, $year_grad, $job_title, $company, $employment_status, $acc_id
        );
    }

    if ($stmt->execute()) {
        header("Location: ../alumni/profile.php?updated=true");
        exit;
    } else {
        echo "<script>
            alert('Error updating profile.');
            window.history.back();
        </script>";
    }
}
?>