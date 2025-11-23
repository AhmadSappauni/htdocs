<?php
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $remember = isset($_POST["remember"]); // Check if "Remember me" checkbox is checked

    // SQL query to check user credentials
    $query_sql = "SELECT * FROM tbl_users WHERE email = '$email'";
    $stmt = $conn->prepare($query_sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Set cookie if login is successful and "Remember me" is checked
            if ($remember) {
                // Set cookie to last for 1 minute (60 seconds)
                setcookie("login", "true", time() + 60, "/");
            }

            // Redirect to dashboard.php
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Email atau password salah.";
        }
    } else {
        echo "Email atau password salah.";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
