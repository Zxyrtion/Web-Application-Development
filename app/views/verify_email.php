<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <div class="container">
    
        <h2>Email Verification</h2>
        <p><?= isset($message) ? htmlspecialchars($message) : 'Processing...' ?></p>
        <p><a href="index.php?action=login">Return to Login</a></p>
    </div>
</body>
</html>
