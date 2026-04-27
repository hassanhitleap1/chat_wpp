<?php

/** @var yii\web\View $this */
/** @var app\models\search\ContactSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

$this->title = 'Contacts';
?>

<div class="page-section">
    <div class="page-header">
        <div>
            <h1 class="page-title">Contacts</h1>
            <p class="page-subtitle">All WhatsApp contacts across your accounts.</p>
        </div>
    </div>

    <div class="filter-bar">
        <?php $form = ActiveForm::begin(['method' => 'get', 'options' => ['class' => 'd-flex gap-2 align-items-center flex-wrap']]); ?>
            <?= $form->field($searchModel, 'phone_number', ['template' => '{input}', 'options' => ['tag' => false]])
                ->textInput(['class' => 'form-control form-control-sm', 'placeholder' => 'Phone number…']) ?>
            <?= $form->field($searchModel, 'display_name', ['template' => '{input}', 'options' => ['tag' => false]])
                ->textInput(['class' => 'form-control form-control-sm', 'placeholder' => 'Name…']) ?>
            <?= Html::submitButton('Search', ['class' => 'btn btn-sm btn-primary']) ?>
            <a href="<?= Url::to(['/contact/index']) ?>" class="btn btn-sm btn-ghost">Clear</a>
        <?php ActiveForm::end(); ?>
    </div>

    <div class="card data-card">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover crm-table'],
            'columns' => [
                [
                    'label'  => 'Contact',
                    'format' => 'raw',
                    'value'  => function($model) {
                        $initials = Html::encode($model->getInitials());
                        $name     = Html::encode($model->getDisplayName());
                        $phone    = Html::encode($model->phone_number);
                        $color    = 'hsl(' . (crc32($model->phone_number) % 360) . ',55%,55%)';
                        $link     = \yii\helpers\Url::to(['/contact/view', 'id' => $model->id]);
                        return "<a href='{$link}' class='user-cell text-decoration-none'>"
                            . "<div class='user-avatar-xs' style='background:{$color}'>{$initials}</div>"
                            . "<div><div class='user-cell-name'>{$name}</div>"
                            . "<div class='user-cell-email'>{$phone}</div></div></a>";
                    },
                ],
                [
                    'attribute' => 'account_id',
                    'label'     => 'Account',
                    'value'     => function($model) {
                        return $model->account ? Html::encode($model->account->name) : '<span class="text-muted">—</span>';
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'is_blocked',
                    'label'     => 'Status',
                    'value'     => function($model) {
                        return $model->is_blocked ? '<span class="status-badge status-banned">Blocked</span>' : '<span class="status-badge status-active">Active</span>';
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'created_at',
                    'label'     => 'First Seen',
                    'value'     => function($model) {
                        return date('d M Y', $model->created_at);
                    },
                ],
                [
                    'label'  => '',
                    'format' => 'raw',
                    'value'  => function($model) {
                        $url = \yii\helpers\Url::to(['/contact/view', 'id' => $model->id]);
                        return "<a href='{$url}' class='btn btn-xs btn-outline-primary'>View</a>";
                    },
                ],
            ],
        ]); ?>
    </div>
</div>
