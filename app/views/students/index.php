<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjs04ProIW7wvR9gXkI7J0Ga2XVsw53Yke2bsdkBbjmmiX"
          crossorigin="anonymous">
</head>
<body class="bg-light">
<main class="container py-5">
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-primary py-3 text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">List of Students</h5>
            <a href="<?= ROOT ?>/students/create" class="btn btn-light btn-sm">+ Add Student</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Sex</th>
                            <th>Birth day</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$students): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No students yet.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($students as $s): ?>
                            <?php
                            $name = "{$s['last_name']}, {$s['first_name']} {$s['middle_name']} {$s['suffix']}";
                            ?>
                            <tr>
                                <td><?= $s["id"] ?></td>
                                <td><?= htmlspecialchars(trim($name)) ?></td>
                                <td><?= htmlspecialchars($s["sex"]) ?></td>
                                <td><?= date("M d, Y", strtotime($s["birth_day"])) ?></td>
                                <td class="text-end">
                                    <a href="<?= ROOT ?>/students/update/<?= $s["id"] ?>"
                                       class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="post"
                                          action="<?= ROOT ?>/students/delete/<?= $s["id"] ?>"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this student?')">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</body>
</html>
