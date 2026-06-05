<?php require_once 'config.php';
requireLogin();

$role = $_SESSION['role'];
if($role == 'admin') {
    include 'admin_dashboard.php';
} elseif($role == 'event_planner') {
    include 'planner_dashboard.php';
} else {
    include 'user_dashboard.php';
}
?>