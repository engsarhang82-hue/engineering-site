<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: signin.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
}

/* HEADER */
.header {
    background-color: #0d47a1;
    color: white;
    padding: 20px;
    font-size: 22px;
}

/* SIDEBAR */
.sidebar {
    width: 220px;
    height: 100vh;
    position: fixed;
    background: #1e293b;
    color: white;
    padding-top: 20px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #334155;
}

/* MAIN */
.main {
    margin-left: 220px;
    padding: 20px;
}

/* CARDS */
.card {
    background: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
</style>

</head>
<body>

<div class="header">
    Engineering Platform Dashboard
</div>

<div class="sidebar">
    <a href="#">Dashboard</a>
    <a href="#">My Projects</a>
    <a href="#">Downloads</a>
    <a href="#">Profile</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="card">
        <h2>Welcome, <?php echo $_SESSION["username"]; ?> 👋</h2>
        <p>You are successfully logged in.</p>
    </div>

    <div class="card">
        <h3>My Account</h3>
        <p>Email: (we will add later)</p>
    </div>

    <div class="card">
        <h3>My Purchases</h3>
        <p>No purchases yet.</p>
    </div>

</div>

</body>
</html>