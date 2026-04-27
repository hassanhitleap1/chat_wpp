<?php

/** @var yii\web\View $this */
/** @var app\models\search\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

$this->title = 'Users';
$csrf = Yii::$app->request->csrfToken;

$roleBadge = function($model) {
    $map = [
        'super_admin' => 'role-super',
        'admin'       => 'role-admin',
        'agent'       => 'role-agent',
        'viewer'      => 'role-viewer',
    ];
    $cls = $map[$model->role] ?? 'bg-secondary';
    return "<span class='role-badge {$cls}'>" . Html::encode($model->getRoleLabel()) . "</span>";
};

$statusBadge = function($model) {
    $map = [User::STATUS_ACTIVE => ['Active', 'status-active'], User::STATUS_INACTIVE => ['Inactive', 'status-inactive'], User::STATUS_BANNED => ['Banned', 'status-banned']];
    [$label, $cls] = $map[$model->status] ?? ['?', 'bg-secondary'];
    return "<span class='status-badge {$cls}'>{$label}</span>";
};
?>

<div class="page-section">
    <div class="page-header">
        <div>
            <h1 class="page-title"><?= Html::encode($this->title) ?></h1>
            <p class="page-subtitle">Manage team members and their access levels.</p>
        </div>
        <?php if (Yii::$app->user->can('users.create')): ?>
            <a href="<?= Url::to(['/user/create']) ?>" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                New User
            </a>
        <?php endif; ?>
    </div>

    <!-- Search / filter bar -->
    <div class="filter-bar">
        <?php $form = ActiveForm::begin(['method' => 'get', 'options' => ['class' => 'd-flex gap-2 align-items-center flex-wrap']]); ?>
            <?= $form->field($searchModel, 'username', ['template' => '{input}', 'options' => ['tag' => false]])
                ->textInput(['class' => 'form-control form-control-sm', 'placeholder' => 'Username…']) ?>
            <?= $form->field($searchModel, 'role', ['template' => '{input}', 'options' => ['tag' => false]])
                ->dropDownList(array_merge(['' => 'All roles'], User::getRoleLabels()), ['class' => 'form-select form-select-sm', 'style' => 'width:140px']) ?>
            <?= $form->field($searchModel, 'status', ['template' => '{input}', 'options' => ['tag' => false]])
                ->dropDownList(['' => 'All status', '1' => 'Active', '0' => 'Inactive', '2' => 'Banned'], ['class' => 'form-select form-select-sm', 'style' => 'width:140px']) ?>
            <?= Html::submitButton('Filter', ['class' => 'btn btn-sm btn-primary']) ?>
            <a href="<?= Url::to(['/user/index']) ?>" class="btn btn-sm btn-ghost">Clear</a>
        <?php ActiveForm::end(); ?>
    </div>

    <div class="card data-card">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover crm-table'],
            'summary'      => '<div class="table-summary">Showing <b>{begin}–{end}</b> of <b>{totalCount}</b> users</div>',
            'columns' => [
                [
                    'attribute' => 'full_name',
                    'label'     => 'Name',
                    'value'     => function($model) {
                        $initials = Html::encode($model->getInitials());
                        $name     = Html::encode($model->getDisplayName());
                        $email    = Html::encode($model->email);
                        $color    = 'hsl(' . (crc32($model->username) % 360) . ',55%,55%)';
                        return "<div class='user-cell'>"
                            . "<div class='user-avatar-xs' style='background:{$color}'>{$initials}</div>"
                            . "<div><div class='user-cell-name'>{$name}</div>"
                            . "<div class='user-cell-email'>{$email}</div></div></div>";
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'role',
                    'value'     => $roleBadge,
                    'format'    => 'raw',
                ],
                [
                    'attribute' => 'status',
                    'value'     => $statusBadge,
                    'format'    => 'raw',
                ],
                [
                    'attribute' => 'last_login_at',
                    'label'     => 'Last Login',
                    'value'     => function($model) {
                        if (!$model->last_login_at) return '<span class="text-muted">Never</span>';
                        return '<span title="' . date('Y-m-d H:i', $model->last_login_at) . '">' . date('d M Y', $model->last_login_at) . '</span>';
                    },
                    'format' => 'raw',
                ],
                [
                    'label'   => 'Actions',
                    'format'  => 'raw',
                    'value'   => function($model) use ($csrf) {
                        $id      = $model->id;
                        $me      = Yii::$app->user->id;
                        $buttons = '';

                        if (Yii::$app->user->can('users.update')) {
                            $buttons .= Html::a('Edit', ['/user/update', 'id' => $id], ['class' => 'btn btn-xs btn-outline-primary']);
                        }

                        if (Yii::$app->user->can('users.update') && $id !== $me) {
                            $icon     = $model->status === 1 ? '⏸' : '▶';
                            $title    = $model->status === 1 ? 'Deactivate' : 'Activate';
                            $buttons .= "<button class='btn btn-xs btn-outline-secondary toggle-status-btn ms-1' data-id='{$id}' title='{$title}'>{$icon}</button>";
                        }

                        if (Yii::$app->user->can('users.delete') && $id !== $me) {
                            $buttons .= Html::a('Delete', ['/user/delete', 'id' => $id], [
                                'class'        => 'btn btn-xs btn-outline-danger ms-1',
                                'data-method'  => 'post',
                                'data-confirm' => 'Deactivate this user?',
                            ]);
                        }

                        return "<div class='action-btns'>{$buttons}</div>";
                    },
                ],
            ],
        ]); ?>
    </div>
</div>

<script>
document.querySelectorAll('.toggle-status-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var id   = this.dataset.id;
        var self = this;
        fetch('/user/toggle-status?id=' + id, {
            method : 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': '<?= $csrf ?>' },
            body   : '_csrf=<?= $csrf ?>'
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) { location.reload(); }
            else { alert(res.message); }
        });
    });
});
</script>
