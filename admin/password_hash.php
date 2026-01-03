<?php
/**
 * Password Hash Generator
 * Use this file to generate password hashes for admin users
 * 
 * Usage: 
 * 1. Open this file in browser: http://localhost/pam-trip/admin/password_hash.php?password=yourpassword
 * 2. Or edit the $password variable below and run this file
 * 
 * DELETE THIS FILE after use for security reasons!
 */

// Get password from URL parameter or set it here
$password = $_GET['password'] ?? 'admin123';

// Generate hash
$hash = password_hash($password, PASSWORD_BCRYPT);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Hash Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #034833;
        }
        .form-group {
            margin: 20px 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            background: #034833;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #056b4f;
        }
        .result {
            margin-top: 30px;
            padding: 20px;
            background: #f0f0f0;
            border-radius: 5px;
            word-break: break-all;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Password Hash Generator</h1>
        
        <div class="warning">
            <strong>⚠️ Security Warning:</strong> Delete this file after generating your password hash!
        </div>
        
        <form method="GET">
            <div class="form-group">
                <label for="password">Enter Password:</label>
                <input type="text" id="password" name="password" value="<?php echo htmlspecialchars($password); ?>" placeholder="Enter password">
            </div>
            <button type="submit">Generate Hash</button>
        </form>
        
        <?php if (!empty($password)): ?>
        <div class="result">
            <h3>Generated Hash:</h3>
            <p><strong><?php echo htmlspecialchars($hash); ?></strong></p>
            
            <h3>SQL Insert Statement:</h3>
            <pre style="background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 5px; overflow-x: auto;">UPDATE `admin_users` SET `password` = '<?php echo htmlspecialchars($hash); ?>' WHERE `username` = 'admin';</pre>
            
            <p><em>Copy the hash above and use it in your database.</em></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>

