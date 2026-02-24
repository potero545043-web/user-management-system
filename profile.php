<?php

require_once '../components/auth.php';
require_once '../components/pdo.php';

requireLogin();

$error = '';
$success = '';
$user_id = $_SESSION['user_id'];


try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching profile: " . $e->getMessage();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $gender = $_POST['gender'] ?? 'other';
    $nationality = trim($_POST['nationality'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    
    if (empty($firstname) || empty($lastname)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE users 
                SET firstname = ?, lastname = ?, gender = ?, nationality = ?, contact_number = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $firstname,
                $lastname,
                $gender,
                $nationality,
                $contact_number,
                $user_id
            ]);
            
            $_SESSION['firstname'] = $firstname;
            $_SESSION['lastname'] = $lastname;
            
            $success = "Profile updated successfully!";
            
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            $error = "Error updating profile: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - User Account</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            color: #2c3e50;
            min-height: 100vh;
        }
        .header {
            background: linear-gradient(135deg, #1a3a52 0%, #2c5f8d 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .header h1 {
            font-size: 28px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        .user-info {
            font-size: 13px;
            margin-top: 8px;
            opacity: 0.9;
        }
        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 14px;
        }
        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
        }
        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card h2 {
            color: #1a3a52;
            margin-bottom: 20px;
            border-bottom: 3px solid #10b981;
            padding-bottom: 12px;
            font-weight: 600;
        }
        .card h3 {
            color: #2c3e50;
            margin-bottom: 18px;
            font-size: 16px;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 22px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
            letter-spacing: 0.3px;
        }
        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #e0e5eb;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        select:focus {
            outline: none;
            border-color: #10b981;
            background: white;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        .readonly {
            background: #e9ecef;
            cursor: not-allowed;
            border-color: #dee2e6 !important;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        button {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 25px;
            text-transform: uppercase;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        button:active {
            transform: translateY(0);
        }
        .error {
            background: #fef2f2;
            color: #ef4444;
            padding: 16px;
            border-radius: 6px;
            margin-bottom: 25px;
            border-left: 4px solid #ef4444;
            font-size: 14px;
            line-height: 1.6;
        }
        .success {
            background: #f0fdf4;
            color: #10b981;
            padding: 16px;
            border-radius: 6px;
            margin-bottom: 25px;
            border-left: 4px solid #10b981;
            font-size: 14px;
            line-height: 1.6;
        }
        .info-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #10b981;
            color: #1a3a52;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }
        hr {
            margin: 28px 0;
            border: none;
            border-top: 2px solid #f0f0f0;
        }
        .action-links {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }
        .action-links a {
            display: inline-block;
            color: #00a8cc;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .action-links a:hover {
            color: #0086a7;
            transform: translateX(2px);
        }
        .required {
            color: #d32f2f;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>My Account</h1>
            <p class="user-info">User: <?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></p>
        </div>
        <div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <!-- Profile Card -->
        <div class="card">
            <h2>Profile Information</h2>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'profile_updated'): ?>
                <div class="success">Profile updated successfully!</div>
            <?php endif; ?>
            
            <div class="info-box">
                You can only edit your own profile information. Username, email, and role are read-only.
            </div>
            
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" readonly class="readonly">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly class="readonly">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="role">Role</label>
                        <input type="text" id="role" value="<?php echo htmlspecialchars(ucfirst($user['role'])); ?>" readonly class="readonly">
                    </div>
                    <div class="form-group">
                        <label for="created_at">Member Since</label>
                        <input type="text" id="created_at" value="<?php echo date('M d, Y', strtotime($user['created_at'])); ?>" readonly class="readonly">
                    </div>
                </div>
                
                <hr style="margin: 25px 0; border: none; border-top: 1px solid #eee;">
                
                <h3 style="margin-bottom: 15px; color: #2c3e50;">Edit Your Details</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstname">First Name <span class="required">*</span></label>
                        <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="lastname">Last Name <span class="required">*</span></label>
                        <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="other" <?php echo $user['gender'] === 'other' ? 'selected' : ''; ?>>Other</option>
                            <option value="male" <?php echo $user['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo $user['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nationality">Nationality</label>
                        <input type="text" id="nationality" name="nationality" value="<?php echo htmlspecialchars($user['nationality']); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number" value="<?php echo htmlspecialchars($user['contact_number']); ?>">
                </div>
                
                <button type="submit">Save Changes</button>
            </form>
            
            <div class="action-links">
                <a href="change_password.php">Change Password</a>
            </div>
        </div>
    </div>
</body>
</html>
