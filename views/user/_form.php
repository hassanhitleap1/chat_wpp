<?php

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var bool $lockRole */

use app\models\User;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$isCreate  = $model->isNewRecord;
$lockRole  = $lockRole ?? false;
?>

<?php $form = ActiveForm::begin(['options' => ['class' => 'needs-validation']]); ?>

<div class="card form-card">
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <?= $form->field($model, 'username')
                    ->textInput(['maxlength' => 50, 'class' => 'form-control', 'placeholder' => 'e.g. john.doe'])
                    ->label('Username') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'email')
                    ->input('email', ['class' => 'form-control', 'placeholder' => 'user@company.com'])
                    ->label('Email Address') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'full_name')
                    ->textInput(['maxlength' => 150, 'class' => 'form-control', 'placeholder' => 'Full Name'])
                    ->label('Full Name') ?>
            </div>

            <div class="col-md-3">
                <?php if ($lockRole): ?>
                    <?= $form->field($model, 'role')
                        ->hiddenInput()
                        ->label(false) ?>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="Super Admin" readonly>
                    </div>
                <?php else: ?>
                    <?= $form->field($model, 'role')
                        ->dropDownList(User::getRoleLabels(), ['class' => 'form-select', 'prompt' => 'Select role'])
                        ->label('Role') ?>
                <?php endif; ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($model, 'status')
                    ->dropDownList(User::getStatusLabels(), ['class' => 'form-select'])
                    ->label('Status') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'password')
                    ->passwordInput(['class' => 'form-control', 'placeholder' => $isCreate ? 'Minimum 8 characters' : 'Leave blank to keep current'])
                    ->label($isCreate ? 'Password *' : 'New Password') ?>
                <?php if (!$isCreate): ?>
                    <div class="form-text">Leave blank to keep the current password.</div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <div class="card-footer form-footer">
        <?= Html::submitButton($isCreate ? 'Create User' : 'Save Changes', ['class' => 'btn btn-primary']) ?>
        <a href="<?= \yii\helpers\Url::to(['/user/index']) ?>" class="btn btn-ghost">Cancel</a>
    </div>
</div>

<?php ActiveForm::end(); ?>
