
<?php

require_once __DIR__ . "/../../config/session.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);

?>

<div class="sidebar">

    <div class="logo">
        🚗 CarRental
    </div>

    <a href="dashboard.php"
       class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        🏠 Dashboard
    </a>

    <a href="profile.php"
       class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
        👤 My Profile
    </a>

    <a href="../cars.php">
        🚘 Browse Cars
    </a>

    <a href="../my_bookings.php">
        📅 My Bookings
    </a>

    <a href="history.php"
       class="<?php echo $current_page == 'history.php' ? 'active' : ''; ?>">
        🕘 Booking History
    </a>

    <a href="settings.php"
       class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
        ⚙️ Settings
    </a>

    <a href="../logout.php">
        🚪 Logout
    </a>

</div>
