<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conn = mysqli_connect("localhost", "root", "", "test");

    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception("Invalid user ID");
    }

    $id = (int) $_GET['id'];

    $stmt = mysqli_prepare($conn, "SELECT name FROM users WHERE id = ?");

    if (!$stmt) {
        throw new Exception("Statement preparation failed");
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        echo htmlspecialchars($row['name']);

    } else {

        echo "User not found";
    }

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

} catch (Exception $e) {

    echo "Error: " . $e->getMessage();
}

?>