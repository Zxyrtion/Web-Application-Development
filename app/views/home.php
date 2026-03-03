<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, <?= htmlspecialchars($user['fullname'] ?? ($_SESSION['email'] ?? 'User')); ?>!</h2>
        <p>You have successfully logged in and verified your email.</p>
        <p><a href="index.php?action=logout" class="btn-logout">Logout</a></p>
    </div>
</body>
</html>
