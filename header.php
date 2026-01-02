<?php
$theme = $_COOKIE['theme'] ?? 'dark';
$theme_class = ($theme === 'dark') ? 'dark-theme' : 'light-theme';
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo isset($page_title) ? $page_title : 'Student Portal'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo htmlspecialchars($theme); ?>-theme">
