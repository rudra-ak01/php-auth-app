<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container mt-4">

<h3>Welcome, <?= $_SESSION['user_name'] ?>!</h3>

<p>You are logged in.</p>

<a href="logout.php" class="btn btn-danger">Logout</a>

</body>
</html>
