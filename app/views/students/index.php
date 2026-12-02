<?php include __DIR__ . "/../layouts/header.php"; ?>
<?php include __DIR__ . "/../layouts/sidebar.php"; ?>
<div class="app-main">
    <?php include __DIR__ . "/../layouts/navbar.php"; ?>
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
<?php include __DIR__ . "/../layouts/footer.php"; ?>
