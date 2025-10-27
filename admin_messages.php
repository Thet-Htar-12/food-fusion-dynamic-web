<?php
include "connectdb.php";
session_start();


$query = "SELECT * FROM contact_us ORDER BY submitted_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - FoodFusion</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
</head>
<body class="admin-message">
    
    <div class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <h3>FoodFusion</h3>
        </div>
        <div class="admin-sidebar-menu">
            <a href="admindashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
            <a href="#" class="active"><i class="fas fa-envelope"></i> <span>Messages</span></a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </div>

    <div class="admin-main-content" id="adminMainContent">
        <div class="admin-header">
            <div class="admin-menu-toggle" onclick="toggleAdminSidebar()">
                <i class="fas fa-bars"></i>
            </div>
            <h1>Messages</h1>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">All Messages</h2>
            </div>
            
            <div class="admin-table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Sent At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($message = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($message['name']); ?></td>
                            <td><?php echo htmlspecialchars($message['email']); ?></td>
                            <td><?php echo htmlspecialchars($message['phone']); ?></td>
                            <td><?php echo htmlspecialchars(substr($message['message'], 0, 50)); ?>...</td>
                            <td><?php echo date('M j, Y g:i a', strtotime($message['submitted_at'])); ?></td>
                            <td>
                            <a href="admin_view_message.php?id=<?php echo $message['id']; ?>" 
                                target="_blank"
                                class="admin-button admin-button-primary">
                                    <i class="fas fa-eye"></i> View
                            </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
       
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const mainContent = document.getElementById('adminMainContent');
            const body = document.body;
            
            sidebar.classList.toggle('active');
            body.classList.toggle('admin-sidebar-active');
            
            
            if (sidebar.classList.contains('active')) {
                document.addEventListener('click', closeAdminSidebarOnClickOutside);
            } else {
                document.removeEventListener('click', closeAdminSidebarOnClickOutside);
            }
        }

        function closeAdminSidebarOnClickOutside(event) {
            const sidebar = document.getElementById('adminSidebar');
            const menuToggle = document.querySelector('.admin-menu-toggle');
            
           
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                toggleAdminSidebar();
            }
        };
    </script>
</body>
</html>
<?php $conn->close(); ?>