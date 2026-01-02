<?php
session_start();
if (isset($_POST['theme'])) {
    $theme = $_POST['theme']; // 'light' or 'dark'
    setcookie('theme', $theme, time() + (86400 * 30), '/'); // expires in 30 days
    $_COOKIE['theme'] = $theme; // update current request
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['theme'])) {
        $theme = $_POST['theme'];

        setcookie('theme', '', time() - 3600, '/workshop7');

        // Make it available immediately without reload issues
        $_COOKIE['theme'] = $theme;
    }
}

$page_title = 'Preferences';

// Read theme from cookie
$theme = $_COOKIE['theme'] ?? 'light';

include 'header.php';
?>

<h2>User Preferences</h2>

<nav>
    <a href="dashboard.php">Dashboard</a> | 
    <a href="preference.php">Preferences</a> | 
    <a href="logout.php">Logout</a>
</nav>

<h3>Select Theme</h3>

<form method="POST">
    <label>
        <input type="radio" name="theme" value="light" <?php echo ($theme === 'light') ? 'checked' : ''; ?>>
        Light Mode
    </label><br>

    <label>
        <input type="radio" name="theme" value="dark" <?php echo ($theme === 'dark') ? 'checked' : ''; ?>>
        Dark Mode
    </label><br><br>

    <input type="submit" value="Save Preference">
</form>

<p class="current-theme">
    Current theme: <?php echo ucfirst($theme); ?> Mode
</p>

<?php include 'footer.php'; ?>
