<?php

// Only known roles may choose a configuration or page include.
if (!isset($role) || !in_array($role, ['admin', 'custodian', 'student'], true)) {
    http_response_code(500);
    exit('Invalid role configuration.');
}

// Load the selected role's navigation, page metadata, and asset names.
$config = require __DIR__ . '/roles/' . $role . '.php';
// Use the requested page, defaulting to its dashboard.
$requestedPage = $_GET['page'] ?? 'dashboard';
$page = is_string($requestedPage) ? $requestedPage : '';
$validPage = array_key_exists($page, $config['pages']);

// Choose a safe title and description, or return a 404 for an unknown page.
if (!$validPage) {
    http_response_code(404);
    $pageTitle = 'Page not found';
    $pageDescription = 'The requested page does not exist.';
} else {
    [$pageTitle, $pageDescription] = $config['pages'][$page];
}

// Escape dynamic values before placing them in HTML.
$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
// Build links to pages within the current role portal.
$route = static function ($pageId) {
    return 'index.php?page=' . rawurlencode($pageId);
};
?>
<!-- Shared page shell: loads role-specific navigation and the selected content include. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#03045e">
    <title><?= $escape($pageTitle) ?> | BITE <?= $escape($config['name']) ?></title>
    <link rel="stylesheet" href="../css/<?= $escape($config['stylesheet']) ?>">
    <?php if ($validPage): ?>
        <script src="../js/<?= $escape($config['script']) ?>" defer></script>
    <?php endif; ?>
</head>
<body data-page="<?= $escape($page) ?>" data-render-mode="php">
<?php if (!$validPage): ?>
    <!-- Show a not-found message instead of including an unknown page file. -->
    <main class="panel">
        <h1><?= $escape($pageTitle) ?></h1>
        <p><?= $escape($pageDescription) ?></p>
        <a href="<?= $escape($route('dashboard')) ?>">Return to dashboard</a>
    </main>
<?php elseif ($role === 'custodian'): ?>
    <!-- Custodian uses its own layout classes and controls. -->
    <div id="app" class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="<?= $escape($route('dashboard')) ?>"><span class="brand-mark">B</span><span><strong>BITE</strong><small>Equipment Management</small></span></a>
            <div class="role-label"><?= $escape($config['roleLabel']) ?></div>
            <nav class="side-navigation">
                <?php foreach ($config['navigation'] as $item): ?>
                    <?php if (isset($item['heading'])): ?>
                        <div class="nav-heading"><?= $escape($item['heading']) ?></div>
                    <?php else: ?>
                        <a class="nav-link<?= $page === $item['id'] ? ' active' : '' ?>" href="<?= $escape($route($item['id'])) ?>"><span class="nav-icon"><?= $escape($item['icon']) ?></span><span><?= $escape($item['label']) ?></span><?php if (isset($item['count'])): ?><span class="nav-count"><?= $escape($item['count']) ?></span><?php endif; ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-bottom"><div class="user-mini"><div class="user-avatar"><?= $escape($config['initials']) ?></div><div><strong><?= $escape($config['displayName']) ?></strong><small><?= $escape($config['accountLabel']) ?></small></div></div><a class="logout-link" href="../../account/logout.php">↪ <span>Logout</span></a></div>
        </aside>
        <main class="main-area">
            <header class="topbar"><button class="menu-button" id="menuButton" aria-label="Toggle menu">☰</button><div class="breadcrumb">BITE <span>/</span> Custodian <span>/</span> <strong><?= $escape($pageTitle) ?></strong></div><div class="topbar-right"><button class="notification-button" aria-label="Notifications">♧<i></i></button><div class="top-user"><div class="user-avatar"><?= $escape($config['initials']) ?></div><div><strong><?= $escape($config['displayName']) ?></strong><small>Custodian</small></div></div></div></header>
            <div class="page-content"><div class="page-heading"><div><p class="eyebrow"><?= $escape($config['workspaceLabel']) ?></p><h1><?= $escape($pageTitle) ?></h1><p><?= $escape($pageDescription) ?></p></div><div class="date-label" id="todayDate"></div></div><?php include __DIR__ . '/content/' . $role . '/' . $page . '.php'; ?><footer class="footer">BITE · School Equipment Inventory and Borrowing Management System</footer></div>
        </main>
    </div>
    <div class="toast" id="toast"></div>
<?php else: ?>
    <!-- Admin and Student share the common sidebar and main content layout. -->
    <div id="app">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="<?= $escape($route('dashboard')) ?>"><span class="brand-mark">B</span><span><strong>BITE</strong><small>Equipment Management</small></span></a>
            <div class="role-label"><?= $escape($config['roleLabel']) ?></div>
            <nav class="side-nav">
                <?php foreach ($config['navigation'] as $item): ?>
                    <?php if (isset($item['heading'])): ?>
                        <div class="nav-heading"><?= $escape($item['heading']) ?></div>
                    <?php else: ?>
                        <a class="nav-link<?= $page === $item['id'] ? ' active' : '' ?>" href="<?= $escape($route($item['id'])) ?>"><span class="nav-icon"><?= $escape($item['icon']) ?></span><?= $escape($item['label']) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-foot"><div class="mini-user"><span class="avatar"><?= $escape($config['initials']) ?></span><div><strong><?= $escape($config['displayName']) ?></strong><small><?= $escape($config['accountLabel']) ?></small></div></div><a class="logout" href="../../account/logout.php">↪ Logout</a></div>
        </aside>
        <main class="main">
            <header class="topbar"><button class="menu-btn" id="menuBtn">☰</button><div class="crumb">BITE / <?= $escape($config['name']) ?> / <strong><?= $escape($pageTitle) ?></strong></div><div class="top-user"><span class="avatar"><?= $escape($config['initials']) ?></span><div class="user-info"><strong><?= $escape($config['displayName']) ?></strong><small><?= $escape($config['name']) ?></small></div></div></header>
            <div class="content"><div class="page-head"><div><p class="eyebrow"><?= $escape($config['workspaceLabel']) ?></p><h1><?= $escape($pageTitle) ?></h1><p><?= $escape($pageDescription) ?></p></div></div><?php include __DIR__ . '/content/' . $role . '/' . $page . '.php'; ?><footer class="footer">BITE · School Equipment Inventory and Borrowing Management System</footer></div>
        </main>
        <div class="toast" id="toast"></div>
    </div>
<?php endif; ?>
</body>
</html>
