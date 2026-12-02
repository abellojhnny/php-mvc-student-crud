<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student | <?= htmlspecialchars(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<?php $s = $student ?? []; $v = function ($key) use ($s) { return htmlspecialchars((string) ($s[$key] ?? "")); }; ?>
<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand"><span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span><span><?= htmlspecialchars(APP_NAME) ?></span></div>
    <nav class="sidebar-nav"><a class="nav-link" href="<?= ROOT ?>/"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a><a class="nav-link" href="<?= ROOT ?>/students"><i class="bi bi-person-lines-fill"></i><span>Student Records</span></a><a class="nav-link active" href="<?= ROOT ?>/students/create"><i class="bi bi-person-plus-fill"></i><span>Add Student</span></a><span class="nav-link disabled-link"><i class="bi bi-gear-fill"></i><span>Settings</span></span></nav>
</aside>
<div class="app-main">
    <header class="topbar"><button class="icon-button sidebar-toggle" type="button" id="sidebarToggle"><i class="bi bi-list"></i></button><div class="topbar-title"><span class="breadcrumb-label">School Administration</span><h1>Add Student</h1></div><div class="profile-placeholder"><span class="profile-avatar">A</span><span class="profile-copy"><strong>Administrator</strong><small>School Office</small></span></div></header>
    <main class="content-area">
        <div class="page-heading">
            <div><h2>Add Student</h2><p>Enter the student's registration details.</p></div>
        </div>

        <section class="panel form-panel">
            <div class="panel-header"><h3>Student information</h3></div>
            <?php if (!empty($errors)): ?><div class="alert alert-danger mx-3 mt-3 mb-0"><strong>Please correct the following fields:</strong></div><?php endif; ?>
            <form method="post" class="student-form" novalidate>
                <div class="form-grid">
                    <?php foreach ([
                        "first_name" => ["First name", "text", true],
                        "middle_name" => ["Middle name", "text", false],
                        "last_name" => ["Last name", "text", true],
                        "suffix" => ["Suffix", "text", false],
                    ] as $field => $config): ?>
                    <div class="form-field <?= !empty($errors[$field]) ? 'has-error' : '' ?>">
                        <label for="<?= $field ?>"><?= $config[0] ?><?php if ($config[2]): ?> <span class="text-danger">*</span><?php endif; ?></label>
                        <input class="form-control" id="<?= $field ?>" name="<?= $field ?>" type="<?= $config[1] ?>" maxlength="<?= $field === 'suffix' ? 20 : 100 ?>" value="<?= $v($field) ?>" <?= $config[2] ? 'required' : '' ?>>
                        <?php if (!empty($errors[$field])): ?><small class="field-error"><?= htmlspecialchars($errors[$field]) ?></small><?php endif; ?>
                    </div>
                    <?php endforeach; ?>

                    <div class="form-field <?= !empty($errors['sex']) ? 'has-error' : '' ?>">
                        <label for="sex">Sex <span class="text-danger">*</span></label>
                        <select class="form-select" id="sex" name="sex" required>
                            <option value="" <?= $v('sex') === '' ? 'selected' : '' ?> disabled>Choose sex</option>
                            <?php foreach (["Male", "Female"] as $option): ?><option value="<?= $option ?>" <?= $v('sex') === $option ? 'selected' : '' ?>><?= $option ?></option><?php endforeach; ?>
                        </select>
                        <?php if (!empty($errors['sex'])): ?><small class="field-error"><?= htmlspecialchars($errors['sex']) ?></small><?php endif; ?>
                    </div>

                    <div class="form-field <?= !empty($errors['birth_day']) ? 'has-error' : '' ?>">
                        <label for="birth_day">Birth date <span class="text-danger">*</span></label>
                        <input class="form-control" id="birth_day" name="birth_day" type="date" max="<?= date('Y-m-d') ?>" value="<?= $v('birth_day') ?>" required>
                        <?php if (!empty($errors['birth_day'])): ?><small class="field-error"><?= htmlspecialchars($errors['birth_day']) ?></small><?php endif; ?>
                    </div>
                </div>
                <div class="form-actions"><a class="btn btn-outline-secondary" href="<?= ROOT ?>/students">Cancel</a><button class="btn btn-primary" type="submit"><i class="bi bi-check-lg"></i> Save Student</button></div>
            </form>
        </section>
    </main>
</div>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
</body>
</html>
