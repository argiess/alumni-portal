<?php
session_start();
include("db.php"); // Make sure this connects correctly to alumnisystem_db

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Get user from DB using username
    $stmt = $conn->prepare("SELECT * FROM alumni_acc WHERE username = ? AND status = 'Approved'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if alumni exists
    if ($result->num_rows === 1) {
        $alumni = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $alumni['password'])) {
            $_SESSION['acc_id'] = $alumni['acc_id']; // Use acc_id as session ID

            echo "<script>
                    // alert('Login successful!');
                    window.location.href = '../alumni/dashboard.php'; // Redirect to dashboard
                  </script>";
        } else {
            echo "<script>
                    alert('Incorrect password!');
                    window.location.href = '../index.php'; // Redirect back to login
                  </script>";
        }
    } else {
        echo "<script>
                alert('Account not found! Your account is either not approved yet.');
                window.location.href = '../index.php';
              </script>";
    }

    $stmt->close();
    $conn->close();
}
?>