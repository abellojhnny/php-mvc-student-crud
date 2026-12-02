<?php $s = $student ?? []; $v = fn($k) => htmlspecialchars($s[$k] ?? ""); ?>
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
<main class="container py-5" style="max-width: 720px">
    <div class="card border-0 shadow-lg">
        <h5 class="card-header bg-primary py-3 text-white"><?= $title ?></h5>
        <div class="card-body p-4">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label for="first_name" class="form-label">First name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name"
                           maxlength="100" value="<?= $v("first_name") ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="middle_name" class="form-label">Middle name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name"
                           maxlength="100" value="<?= $v("middle_name") ?>">
                </div>

                <div class="col-md-8">
                    <label for="last_name" class="form-label">Last name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name"
                           maxlength="100" value="<?= $v("last_name") ?>" required>
                </div>

                <div class="col-md-4">
                    <label for="suffix" class="form-label">Suffix</label>
                    <input type="text" class="form-control" id="suffix" name="suffix"
                           maxlength="20" placeholder="Jr., III" value="<?= $v("suffix") ?>">
                </div>

                <div class="col-md-6">
                    <label for="sex" class="form-label">Sex</label>
                    <select class="form-select" id="sex" name="sex" required>
                        <option value="" disabled <?= $v("sex") === "" ? "selected" : "" ?>>Choose...</option>
                        <?php foreach (["Male", "Female"] as $opt): ?>
                            <option <?= $v("sex") === $opt ? "selected" : "" ?>><?= $opt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="birth_day" class="form-label">Birth day</label>
                    <input type="date" class="form-control" id="birth_day" name="birth_day"
                           value="<?= $v("birth_day") ?>" required>
                </div>

                <div class="col-12 d-flex gap-2 justify-content-end">
                    <a href="<?= ROOT ?>/students" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
