<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);

/** @var User $currentUser */
$currentUser = Yii::$app->user->identity;
$roleBadges  = [
    'super_admin' => ['label' => 'Super Admin', 'class' => 'role-super'],
    'admin'       => ['label' => 'Admin',       'class' => 'role-admin'],
    'agent'       => ['label' => 'Agent',       'class' => 'role-agent'],
    'viewer'      => ['label' => 'Viewer',      'class' => 'role-viewer'],
];
$currentRole = $roleBadges[$currentUser->role] ?? ['label' => ucfirst($currentUser->role), 'class' => 'role-agent'];
$currentPath = Yii::$app->controller->id;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Html::encode($this->title) ?> — WhatsApp CRM</title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="app-wrapper">

    <!-- ── Sidebar ───────────────────────────────────────────────────────── -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" fill="#25D366"/>
                </svg>
            </div>
            <div class="brand-text">
                <span class="brand-name">WA CRM</span>
                <span class="brand-version">v1.0</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">MAIN</div>

            <a href="<?= Url::to(['/inbox/index']) ?>" class="nav-item <?= $currentPath === 'inbox' ? 'active' : '' ?>">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </span>
                <span class="nav-label">Inbox</span>
                <span class="nav-badge" id="sidebar-unread" style="display:none">0</span>
            </a>

            <a href="<?= Url::to(['/contact/index']) ?>" class="nav-item <?= $currentPath === 'contact' ? 'active' : '' ?>">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <span class="nav-label">Contacts</span>
            </a>

            <?php if (Yii::$app->user->can('labels.manage')): ?>
            <a href="<?= Url::to(['/label/index']) ?>" class="nav-item <?= $currentPath === 'label' ? 'active' : '' ?>">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                </span>
                <span class="nav-label">Labels</span>
            </a>
            <?php endif; ?>

            <?php if (Yii::$app->user->can('accounts.view')): ?>
            <div class="nav-section-label">SETTINGS</div>
            <a href="<?= Url::to(['/account/index']) ?>" class="nav-item <?= $currentPath === 'account' ? 'active' : '' ?>">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                </span>
                <span class="nav-label">WA Accounts</span>
            </a>
            <?php endif; ?>

            <?php if (Yii::$app->user->can('users.view')): ?>
            <a href="<?= Url::to(['/user/index']) ?>" class="nav-item <?= $currentPath === 'user' ? 'active' : '' ?>">
                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </span>
                <span class="nav-label">Users</span>
            </a>
            <?php endif; ?>
        </nav>

        <!-- User card at bottom -->
        <div class="sidebar-user">
            <div class="user-avatar-sm">
                <?php if ($currentUser->avatar): ?>
                    <img src="<?= Html::encode($currentUser->avatar) ?>" alt="">
                <?php else: ?>
                    <?= Html::encode($currentUser->getInitials()) ?>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?= Html::encode($currentUser->getDisplayName()) ?></div>
                <div class="user-role <?= $currentRole['class'] ?>"><?= $currentRole['label'] ?></div>
            </div>
            <a href="<?= Url::to(['/site/logout']) ?>" data-method="post" class="logout-btn" title="Logout">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </a>
        </div>
    </aside>

    <!-- ── Main area ──────────────────────────────────────────────────────── -->
    <div class="main-area">

        <!-- Top bar -->
        <header class="topbar">
            <button class="sidebar-toggle d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>

            <div class="topbar-search">
                <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="globalSearch" placeholder="Search conversations, contacts…" autocomplete="off">
            </div>

            <div class="topbar-actions">
                <div class="topbar-title"><?= Html::encode($this->title ?: 'WhatsApp CRM') ?></div>
            </div>
        </header>

        <!-- Flash messages -->
        <div class="flash-container px-4 pt-3">
            <?php foreach (['success', 'error', 'warning', 'info'] as $type): ?>
                <?php if (Yii::$app->session->hasFlash($type)): ?>
                    <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show" role="alert">
                        <?= Html::encode(Yii::$app->session->getFlash($type)) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Page content -->
        <main class="page-content">
            <?= $content ?>
        </main>
    </div>
</div>

<script>
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('sidebar-open');
});
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
