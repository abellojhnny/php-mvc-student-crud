<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records | <?= htmlspecialchars(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand"><span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span><span><?= htmlspecialchars(APP_NAME) ?></span></div>
    <nav class="sidebar-nav"><a class="nav-link" href="<?= ROOT ?>/"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a><a class="nav-link active" href="<?= ROOT ?>/students"><i class="bi bi-person-lines-fill"></i><span>Student Records</span></a><a class="nav-link" href="<?= ROOT ?>/students/create"><i class="bi bi-person-plus-fill"></i><span>Add Student</span></a><span class="nav-link disabled-link"><i class="bi bi-gear-fill"></i><span>Settings</span></span></nav>
</aside>
<div class="app-main">
    <header class="topbar"><button class="icon-button sidebar-toggle" type="button" id="sidebarToggle"><i class="bi bi-list"></i></button><div class="topbar-title"><span class="breadcrumb-label">School Administration</span><h1>Student Records</h1></div><div class="profile-placeholder"><span class="profile-avatar">A</span><span class="profile-copy"><strong>Administrator</strong><small>School Office</small></span></div></header>
    <main class="content-area">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= htmlspecialchars($flash["type"]) ?> flash-message" role="alert">
                <?= htmlspecialchars($flash["message"]) ?>
            </div>
        <?php endif; ?>

        <div class="page-heading">
            <div>
                <h2>Student Records</h2>
                <p><?= count($students) ?> <?= count($students) === 1 ? "record" : "records" ?> found.</p>
            </div>
            <a class="btn btn-primary action-button" href="<?= ROOT ?>/students/create"><i class="bi bi-plus-lg"></i> Add Student</a>
        </div>

        <section class="panel">
            <div class="panel-header">
                <h3>All students</h3>
                <form class="search-form" method="get" action="<?= ROOT ?>/students">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input class="form-control" id="studentSearch" name="search" type="search" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Search students">
                        <?php if (!empty($search)): ?><button class="clear-search" id="clearSearch" type="button" title="Clear search"><i class="bi bi-x-lg"></i></button><?php endif; ?>
                    </div>
                </form>
            </div>

            <?php if (empty($students)): ?>
                <div class="empty-state">
                    <i class="bi bi-person-x"></i>
                    <p><?= !empty($search) ? "No students match your search." : "No student records have been added." ?></p>
                    <?php if (!empty($search)): ?><a class="btn btn-outline-primary" href="<?= ROOT ?>/students">Clear search</a>
                    <?php else: ?><a class="btn btn-primary" href="<?= ROOT ?>/students/create">Add Student</a><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Student ID</th><th>Complete name</th><th>Sex</th><th>Birth date</th><th>Created date</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($students as $row): ?>
                            <?php $name = trim($row["first_name"] . " " . $row["middle_name"] . " " . $row["last_name"] . " " . $row["suffix"]); ?>
                            <tr>
                                <td>#<?= (int) $row["id"] ?></td>
                                <td><strong><?= htmlspecialchars($name) ?></strong></td>
                                <td><span class="badge text-bg-light border"><?= htmlspecialchars($row["sex"]) ?></span></td>
                                <td><?= htmlspecialchars(date("M d, Y", strtotime($row["birth_day"]))) ?></td>
                                <td><?= htmlspecialchars(date("M d, Y", strtotime($row["created_at"]))) ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="table-action" href="<?= ROOT ?>/students/update/<?= (int) $row["id"] ?>" title="Edit student"><i class="bi bi-pencil"></i></a>
                                        <form class="delete-form" method="post" action="<?= ROOT ?>/students/delete/<?= (int) $row["id"] ?>" data-student-name="<?= htmlspecialchars($name) ?>">
                                            <button class="table-action delete" type="submit" title="Delete student"><i class="bi bi-trash3"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
</body>
</html>
