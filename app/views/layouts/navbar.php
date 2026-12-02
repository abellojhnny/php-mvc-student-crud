<header class="topbar">
    <button class="icon-button sidebar-toggle" type="button" id="sidebarToggle" aria-label="Toggle navigation" aria-controls="appSidebar">
        <i class="bi bi-list"></i>
    </button>
    <div class="topbar-title">
        <span class="breadcrumb-label">School Administration</span>
        <h1><?= htmlspecialchars($pageTitle ?? $title ?? 'Dashboard') ?></h1>
    </div>
    <div class="profile-placeholder" aria-label="Administrator profile">
        <span class="profile-avatar">A</span>
        <span class="profile-copy">
            <strong>Administrator</strong>
            <small>School Office</small>
        </span>
        <i class="bi bi-chevron-down"></i>
    </div>
</header>
