<?php
$pageTitle = $pageTitle ?? 'Speed Cash System';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | Speed Cash System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= !empty($_SESSION['user_id']) ? 'dashboard.php' : 'index.php' ?>">
        <span class="brand-mark" aria-hidden="true">SC</span>
        <span>Speed Cash <small>PERSONAL FINANCE</small></span>
    </a>
    <?php if (!empty($_SESSION['user_id'])): ?>
        <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
            <a class="<?= $currentPage === 'add_income.php' ? 'active' : '' ?>" href="add_income.php">Add Income</a>
            <a class="<?= $currentPage === 'add_expense.php' ? 'active' : '' ?>" href="add_expense.php">Add Expense</a>
            <a class="<?= $currentPage === 'transactions.php' ? 'active' : '' ?>" href="transactions.php">Transactions</a>
            <a class="<?= $currentPage === 'reports.php' ? 'active' : '' ?>" href="reports.php">Reports</a>
            <a class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>" href="profile.php">Profile</a>
            <form class="logout-form" action="logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <button class="nav-logout" type="submit">Logout</button>
            </form>
        </nav>
    <?php else: ?>
        <nav class="main-nav" aria-label="Account navigation">
            <a href="login.php">Login</a>
            <a class="button button-small" href="register.php">Create account</a>
        </nav>
    <?php endif; ?>
</header>
<main class="page-shell">
<?php $flash = get_flash(); ?>
<?php if ($flash): ?>
    <div class="alert alert-<?= h($flash['type']) ?>" role="status"><?= h($flash['message']) ?></div>
<?php endif; ?>
