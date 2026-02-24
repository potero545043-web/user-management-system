<?php

require_once '../components/auth.php';
require_once '../components/pdo.php';

requireAdmin();

try {
   
    $stmt = $pdo->prepare("
        SELECT id, username, email, role, firstname, lastname, gender, nationality, contact_number, created_at 
        FROM users 
        ORDER BY id DESC
    ");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching users: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Users Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #2c3e50;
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
        .header > div:first-child {
            flex: 1;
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
            font-weight: 500;
            font-size: 14px;
        }
        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
        }
        .container {
            max-width: 1400px;
            margin: 35px auto;
            padding: 0 20px;
        }
        .controls {
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .add-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 14px;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
        }
        .search-box {
            flex: 1;
            padding: 11px 16px;
            border: 2px solid #e0e5eb;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }
        .search-box:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        .users-table {
            background: white;
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        .users-table th {
            background: linear-gradient(135deg, #1a3a52 0%, #2c5f8d 100%);
            color: white;
            padding: 16px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .users-table td {
            padding: 14px 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .users-table tr:hover {
            background: #f8fafc;
        }
        .role-admin {
            background: #ef4444;
            color: white;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .role-user {
            background: #10b981;
            color: white;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .actions {
            display: flex;
            gap: 8px;
        }
        .btn-view, .btn-edit, .btn-delete {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-view {
            background: #10b981;
            color: white;
        }
        .btn-edit {
            background: #10b981;
            color: white;
        }
        .btn-delete {
            background: #ef4444;
            color: white;
        }
        .btn-view:hover, .btn-edit:hover, .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>User Management Dashboard</h1>
            <p style="font-size: 12px; margin-top: 5px;">Admin: <?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></p>
        </div>
        <div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'user_deleted'): ?>
            <div class="success">User deleted successfully!</div>
        <?php endif; ?>
        
        <div class="controls">
            <a href="admin_user_create.php" class="add-btn">+ Add New User</a>
            <input type="text" class="search-box" id="searchBox" placeholder="Search by username or email...">
        </div>
        
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Nationality</th>
                    <th>Contact</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <?php foreach ($users as $user): ?>
                    <tr class="user-row" data-username="<?php echo htmlspecialchars(strtolower($user['username'])); ?>" data-email="<?php echo htmlspecialchars(strtolower($user['email'])); ?>">
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="role-admin">ADMIN</span>
                            <?php else: ?>
                                <span class="role-user">USER</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></td>
                        <td><?php echo htmlspecialchars(ucfirst($user['gender'])); ?></td>
                        <td><?php echo htmlspecialchars($user['nationality']); ?></td>
                        <td><?php echo htmlspecialchars($user['contact_number']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <div class="actions">
                                <a href="admin_user_edit.php?id=<?php echo $user['id']; ?>" class="btn-edit">Edit</a>
                                <a href="admin_user_delete.php?id=<?php echo $user['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <script>
        document.getElementById('searchBox').addEventListener('keyup', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.user-row');
            
            rows.forEach(row => {
                const username = row.getAttribute('data-username');
                const email = row.getAttribute('data-email');
                
                if (username.includes(searchTerm) || email.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
