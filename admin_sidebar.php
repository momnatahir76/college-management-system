<?php
// Get the current page name from the URL string to set active highlight states automatically
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fa-solid fa-graduation-cap"></i> CMS Admin
    </div>
    <ul class="sidebar-menu">
        <li class="sidebar-item <?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">
            <a href="admin_dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        </li>
        <li class="sidebar-item <?php echo ($current_page == 'manage_students.php') ? 'active' : ''; ?>">
            <a href="manage_students.php"><i class="fa-solid fa-user-graduate"></i> Students</a>
        </li>
        <li class="sidebar-item <?php echo ($current_page == 'manage_teachers.php') ? 'active' : ''; ?>">
            <a href="manage_teachers.php"><i class="fa-solid fa-chalkboard-teacher"></i> Teachers</a>
        </li>
        <li>
   <li class="sidebar-item <?php echo ($current_page == 'manage_parents.php') ? 'active' : ''; ?>">
    <a href="manage_parents.php"><i class="fa-solid fa-user-group"></i> Parents</a>
</li>
        
        <li class="sidebar-item <?php echo ($current_page == 'manage_leaves.php') ? 'active' : ''; ?>">
            <a href="manage_leaves.php"><i class="fa-solid fa-envelope-open-text"></i> Leaves</a>
        </li>
        <li class="sidebar-item <?php echo ($current_page == 'post_notice.php') ? 'active' : ''; ?>">
            <a href="post_notice.php"><i class="fa-solid fa-bullhorn"></i> Notices</a>
        </li>
         <li class="sidebar-item <?php echo ($current_page == 'assign_subject.php') ? 'active' : ''; ?>">
            <a href="assign_subject.php"><i class="fa-solid fa-book-bookmark"></i> Assign Subjects</a>
        </li>
        <li class="sidebar-item <?php echo ($current_page == 'manage_admins.php') ? 'active' : ''; ?>">
            <a href="manage_admins.php"><i class="fa-solid fa-user-shield"></i> Manage Admins</a>
        </li>
        <li class="sidebar-item <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
            <a href="settings.php"><i class="fa-solid fa-sliders"></i> Settings</a>
        </li>
        </li>
    </ul>
</div>