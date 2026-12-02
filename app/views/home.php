<?php include __DIR__ . "/layouts/header.php"; ?>
<?php include __DIR__ . "/layouts/sidebar.php"; ?>
<div class="app-main">
    <?php include __DIR__ . "/layouts/navbar.php"; ?>
    <main class="content-area">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= htmlspecialchars($flash["type"]) ?> flash-message" role="alert">
                <?= htmlspecialchars($flash["message"]) ?>
            </div>
        <?php endif; ?>

        <div class="page-heading">
            <div>
                <h2>Overview</h2>
                <p>Monitor and manage student records.</p>
            </div>
            <a class="btn btn-primary action-button" href="<?= ROOT ?>/students/create">
                <i class="bi bi-plus-lg"></i> Add Student
            </a>
        </div>

        <section class="stat-grid" aria-label="Student statistics">
            <article class="stat-card">
                <span class="stat-icon navy"><i class="bi bi-person-vcard"></i></span>
                <span><strong class="stat-value"><?= (int) $stats["total"] ?></strong><small class="stat-label">Total students</small></span>
            </article>
            <article class="stat-card">
                <span class="stat-icon green"><i class="bi bi-gender-male"></i></span>
                <span><strong class="stat-value"><?= (int) $stats["male"] ?></strong><small class="stat-label">Male students</small></span>
            </article>
            <article class="stat-card">
                <span class="stat-icon amber"><i class="bi bi-gender-female"></i></span>
                <span><strong class="stat-value"><?= (int) $stats["female"] ?></strong><small class="stat-label">Female students</small></span>
            </article>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h3>Recently added</h3>
                <a class="btn btn-sm btn-outline-primary" href="<?= ROOT ?>/students">View all records</a>
            </div>
            <?php if (empty($stats["recent"])): ?>
                <div class="empty-state">
                    <i class="bi bi-person-plus"></i>
                    <p>No student records yet.</p>
                    <a class="btn btn-primary action-button" href="<?= ROOT ?>/students/create">Add the first student</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>ID</th><th>Student name</th><th>Sex</th><th>Birth date</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($stats["recent"] as $row): ?>
                            <?php
                            $name = trim($row["first_name"] . " " . $row["middle_name"] . " " . $row["last_name"] . " " . $row["suffix"]);
                            ?>
                            <tr>
                                <td>#<?= (int) $row["id"] ?></td>
                                <td><strong><?= htmlspecialchars($name) ?></strong></td>
                                <td><?= htmlspecialchars($row["sex"]) ?></td>
                                <td><?= htmlspecialchars(date("M d, Y", strtotime($row["birth_day"]))) ?></td>
                                <td><div class="table-actions"><a class="table-action" href="<?= ROOT ?>/students/update/<?= (int) $row["id"] ?>" title="Edit student"><i class="bi bi-pencil"></i></a></div></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
<?php include __DIR__ . "/layouts/footer.php"; ?>
