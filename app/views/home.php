<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | <?= htmlspecialchars(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand"><span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span><span><?= htmlspecialchars(APP_NAME) ?></span></div>
    <nav class="sidebar-nav">
        <a class="nav-link active" href="<?= ROOT ?>/"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
        <a class="nav-link" href="<?= ROOT ?>/students"><i class="bi bi-person-lines-fill"></i><span>Student Records</span></a>
        <a class="nav-link" href="<?= ROOT ?>/students/create"><i class="bi bi-person-plus-fill"></i><span>Add Student</span></a>
        <span class="nav-link disabled-link"><i class="bi bi-gear-fill"></i><span>Settings</span></span>
    </nav>
</aside>
<div class="app-main">
    <header class="topbar">
        <button class="icon-button sidebar-toggle" type="button" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <div class="topbar-title"><span class="breadcrumb-label">School Administration</span><h1>Dashboard</h1></div>
        <div class="profile-placeholder"><span class="profile-avatar">A</span><span class="profile-copy"><strong>Administrator</strong><small>School Office</small></span></div>
    </header>
    <main class="content-area">
        <?php if (!empty($flash)): ?><div class="alert alert-<?= htmlspecialchars($flash["type"]) ?> flash-message" role="alert"><?= htmlspecialchars($flash["message"]) ?></div><?php endif; ?>
        <div class="page-heading"><div><h2>Overview</h2><p>Monitor and manage student records.</p></div><a class="btn btn-primary action-button" href="<?= ROOT ?>/students/create"><i class="bi bi-plus-lg"></i> Add Student</a></div>
        <section class="stat-grid">
            <article class="stat-card"><span class="stat-icon navy"><i class="bi bi-person-vcard"></i></span><span><strong class="stat-value"><?= (int) $stats["total"] ?></strong><small class="stat-label">Total students</small></span></article>
            <article class="stat-card"><span class="stat-icon green"><i class="bi bi-gender-male"></i></span><span><strong class="stat-value"><?= (int) $stats["male"] ?></strong><small class="stat-label">Male students</small></span></article>
            <article class="stat-card"><span class="stat-icon amber"><i class="bi bi-gender-female"></i></span><span><strong class="stat-value"><?= (int) $stats["female"] ?></strong><small class="stat-label">Female students</small></span></article>
        </section>
        <section class="panel">
            <div class="panel-header"><h3>Recently added</h3><a class="btn btn-sm btn-outline-primary" href="<?= ROOT ?>/students">View all records</a></div>
            <?php if (empty($stats["recent"])): ?>
            <div class="empty-state"><i class="bi bi-person-plus"></i><p>No student records yet.</p><a class="btn btn-primary" href="<?= ROOT ?>/students/create">Add the first student</a></div>
            <?php else: ?>
            <div class="table-responsive"><table class="table align-middle"><thead><tr><th>ID</th><th>Student name</th><th>Sex</th><th>Birth date</th><th class="text-end">Actions</th></tr></thead><tbody>
            <?php foreach ($stats["recent"] as $row): ?><?php $name = trim($row["first_name"] . " " . $row["middle_name"] . " " . $row["last_name"] . " " . $row["suffix"]); ?>
            <tr><td>#<?= (int) $row["id"] ?></td><td><strong><?= htmlspecialchars($name) ?></strong></td><td><?= htmlspecialchars($row["sex"]) ?></td><td><?= htmlspecialchars(date("M d, Y", strtotime($row["birth_day"]))) ?></td><td><div class="table-actions"><a class="table-action" href="<?= ROOT ?>/students/update/<?= (int) $row["id"] ?>" title="Edit student"><i class="bi bi-pencil"></i></a></div></td></tr>
            <?php endforeach; ?></tbody></table></div>
            <?php endif; ?>
        </section>
    </main>
</div>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
</body>
</html>
