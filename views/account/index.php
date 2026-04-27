<?php

/** @var yii\web\View $this */
/** @var app\models\WhatsappAccount[] $accounts */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'WhatsApp Accounts';
$csrf = Yii::$app->request->csrfToken;
?>

<div class="page-section">
    <div class="page-header">
        <div>
            <h1 class="page-title">WhatsApp Accounts</h1>
            <p class="page-subtitle">Manage your connected Meta / WhatsApp Business accounts.</p>
        </div>
        <?php if (Yii::$app->user->can('accounts.create')): ?>
            <a href="<?= Url::to(['/account/create']) ?>" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Account
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($accounts)): ?>
        <div class="empty-state">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity=".3"><rect x="5" y="2" width="14" height="20" rx="2"/></svg>
            <h3>No accounts yet</h3>
            <p>Add your first WhatsApp Business account to start receiving messages.</p>
            <?php if (Yii::$app->user->can('accounts.create')): ?>
                <a href="<?= Url::to(['/account/create']) ?>" class="btn btn-primary mt-2">Add Account</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="accounts-grid">
            <?php foreach ($accounts as $account): ?>
                <div class="account-card">
                    <div class="account-card-header">
                        <div class="account-icon <?= $account->status ? 'online' : 'offline' ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z" fill="<?= $account->status ? '#25D366' : '#94a3b8' ?>"/>
                            </svg>
                        </div>
                        <div class="account-info">
                            <h3 class="account-name"><?= Html::encode($account->name) ?></h3>
                            <div class="account-phone"><?= Html::encode($account->phone_number) ?></div>
                        </div>
                        <div class="account-badges">
                            <span class="status-badge <?= $account->status ? 'status-active' : 'status-inactive' ?>">
                                <?= $account->getStatusLabel() ?>
                            </span>
                            <?php if ($account->is_verified): ?>
                                <span class="badge-verified" title="Webhook verified">✓ Verified</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="account-meta">
                        <div class="meta-item">
                            <span class="meta-label">API Version</span>
                            <code><?= Html::encode($account->api_version) ?></code>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Phone Number ID</span>
                            <code><?= Html::encode(substr($account->phone_number_id, 0, 12)) ?>…</code>
                        </div>
                    </div>

                    <div class="account-card-footer">
                        <button class="btn btn-xs btn-test-connection" data-id="<?= $account->id ?>" data-url="<?= Url::to(['/account/test-connection', 'id' => $account->id]) ?>">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>
                            Test Connection
                        </button>

                        <?php if (Yii::$app->user->can('accounts.update')): ?>
                            <a href="<?= Url::to(['/account/update', 'id' => $account->id]) ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                        <?php endif; ?>

                        <?php if (Yii::$app->user->can('accounts.delete')): ?>
                            <?= Html::a('Delete', ['/account/delete', 'id' => $account->id], [
                                'class'        => 'btn btn-xs btn-outline-danger',
                                'data-method'  => 'post',
                                'data-confirm' => "Delete account '{$account->name}'? This cannot be undone.",
                            ]) ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.btn-test-connection').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var url  = this.dataset.url;
        var self = this;
        self.disabled = true;
        self.textContent = 'Testing…';

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                self.textContent = '✓ ' + (res.phone_display_name || 'Connected');
                self.classList.add('btn-success-xs');
            } else {
                self.textContent = '✗ ' + (res.error || 'Failed');
                self.classList.add('btn-danger-xs');
            }
            setTimeout(function() { self.disabled = false; self.textContent = 'Test Connection'; self.className = self.className.replace(/btn-(success|danger)-xs/g,''); }, 4000);
        })
        .catch(function() { self.textContent = '✗ Network error'; self.disabled = false; });
    });
});
</script>
