<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <div class="container">
        <h2>Enter OTP</h2>
        <p>A 6-digit code has been sent to your email. Please enter it below:</p>
        
        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>


        <form method="POST">
            <label>OTP Code:</label>
            <input type="text" name="otp" maxlength="6" inputmode="numeric" required>
            
            <button type="submit">Verify OTP</button>
        </form>
    </div>
</body>
</html>
