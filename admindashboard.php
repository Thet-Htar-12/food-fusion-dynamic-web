<?php
include "connectdb.php";

if (!isset($_COOKIE['email'])) {
    header("Location: homepage.php");
    exit();
}

$email = $_COOKIE['email'];

$stmt = $conn->prepare("SELECT role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($role);
$stmt->fetch();
$stmt->close();

if ($role === 'admin') {
    
    $result = $conn->query("SELECT * FROM recipes");
} else {

    $stmt = $conn->prepare("SELECT * FROM recipes WHERE user_id = (SELECT user_id FROM users WHERE email = ?)");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
}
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
<body class="admin-dashboard">
   
    <div class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <h3>FoodFusion</h3>
        </div>
        <div class="admin-sidebar-menu">
            <a href="#" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
            <a href="admin_messages.php"><i class="fas fa-envelope"></i> <span>Messages</span></a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </div>

    
    <div class="admin-main-content" id="adminMainContent">
        <div class="admin-header">
            <div class="admin-menu-toggle" onclick="toggleAdminSidebar()">
                <i class="fas fa-bars"></i>
            </div>
            <div class="admin-user-info">
                <div class="admin-user-avatar"><?php echo substr(htmlspecialchars($_COOKIE['name']), 0, 1); ?></div>
                <div>
                    <div class="admin-user-name"><?php echo htmlspecialchars($_COOKIE['name']); ?></div>
                    <div class="admin-user-role">Admin</div>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Recipe Management</h2>
                <div class="admin-controls">
                    <a href="homepage.php" class="admin-button admin-button-warning">
                        <i class="fas fa-home"></i> Home
                    </a>
                </div>
            </div>

            <div class="admin-table-responsive">
                <table class="admin-table" id="adminTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Ingredients</th>
                            <th>Instructions</th>
                            <th>Cuisine</th>
                            <th>Dietary</th>
                            <th>Difficulty</th>
                            <th>Media</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            while($row = $result->fetch_assoc()){
                                echo 
                                "<tr>
                                    <td>".substr($row['recipe_title'], 0, 30)."...</td>
                                    <td>".substr($row['recipe_description'], 0, 30)."...</td>
                                    <td>".substr($row['ingredients'], 0, 30)."...</td>
                                    <td>".substr($row['instructions'], 0, 30)."...</td>
                                    <td><span class='admin-badge admin-badge-primary'>".$row['cuisine_type']."</span></td>
                                    <td><span class='admin-badge admin-badge-success'>".$row['dietary_preference']."</span></td>
                                    <td><span class='admin-badge admin-badge-warning'>".$row['difficulty']."</span></td>
                                    <td>
                                        <div style='display: flex; gap: 5px;'>
                                            <a href='" . $row['recipe_image'] . "' target='_blank' class='admin-button admin-button-primary' style='padding: 3px 8px;'><i class='fas fa-image'></i></a>
                                            <a href='".$row['recipe_video']."' target='_blank' class='admin-button admin-button-danger' style='padding: 3px 8px;'><i class='fas fa-video'></i></a>
                                        </div>
                                    </td>
                                    <td class='admin-table-actions'>
                                        <button class='admin-button admin-button-success' onclick=\"showAdminModal('admin_edit_".$row['recipe_id']."')\"><i class='fas fa-edit'></i></button>
                                        <button class='admin-button admin-button-danger' onclick=\"showAdminModal('admin_delete_".$row['recipe_id']."')\"><i class='fas fa-trash'></i></button>
                                    </td>
                                </tr>";
                                include('admin_edit_delete.php');
                            }
                        ?>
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
        }

        function showAdminModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeAdminModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('admin-modal')) {
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            $('#adminTable').DataTable({
                "pagingType": "full_numbers",
                "responsive": true,
                "language": {
                    "paginate": {
                        "previous": "‹",
                        "next": "›",
                        "first": "«",
                        "last": "»"
                    }
                }
            });
        });
    </script>
</body>
</html>