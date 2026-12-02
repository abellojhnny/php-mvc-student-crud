<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
        <span><?= htmlspecialchars(APP_NAME) ?></span>
    </div>

    <nav class="sidebar-nav" aria-label="Primary navigation">
        <a class="nav-link <?= ($title ?? '') === 'Dashboard' ? 'active' : '' ?>" href="<?= ROOT ?>/">
            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
        </a>
        <a class="nav-link <?= strpos($title ?? '', 'Student') !== false ? 'active' : '' ?>" href="<?= ROOT ?>/students">
            <i class="bi bi-person-lines-fill"></i><span>Student Records</span>
        </a>
        <a class="nav-link <?= ($title ?? '') === 'Add Student' ? 'active' : '' ?>" href="<?= ROOT ?>/students/create">
            <i class="bi bi-person-plus-fill"></i><span>Add Student</span>
        </a>
        <span class="nav-link disabled-link">
            <i class="bi bi-gear-fill"></i><span>Settings</span>
        </span>
    </nav>

    <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span>System operational</span>
    </div>
</aside>
