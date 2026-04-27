<?php

/** @var yii\web\View $this */
/** @var app\models\WhatsappAccount $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<?php $form = ActiveForm::begin(); ?>

<div class="card form-card">
    <div class="card-header">
        <h5 class="mb-0">Meta / WhatsApp Credentials</h5>
        <p class="text-muted small mb-0">Find these values in your <a href="https://developers.facebook.com/apps" target="_blank">Meta App Dashboard</a>.</p>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <?= $form->field($model, 'name')
                    ->textInput(['class' => 'form-control', 'placeholder' => 'e.g. Support Line'])
                    ->label('Account Name') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'phone_number')
                    ->textInput(['class' => 'form-control', 'placeholder' => '+1234567890'])
                    ->label('Phone Number (with country code)') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'phone_number_id')
                    ->textInput(['class' => 'form-control', 'placeholder' => '123456789'])
                    ->hint('Found in Meta App → WhatsApp → API Setup')
                    ->label('Phone Number ID') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'waba_id')
                    ->textInput(['class' => 'form-control', 'placeholder' => '987654321'])
                    ->hint('WhatsApp Business Account ID')
                    ->label('WABA ID') ?>
            </div>

            <div class="col-12">
                <?= $form->field($model, 'access_token')
                    ->textarea(['class' => 'form-control font-monospace', 'rows' => 3, 'placeholder' => 'EAAxxxxx… (permanent system user token recommended)'])
                    ->hint('Use a permanent System User token for production. Never use temporary tokens.')
                    ->label('Permanent Access Token') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'app_id')
                    ->textInput(['class' => 'form-control', 'placeholder' => 'Meta App ID (optional)'])
                    ->label('Meta App ID') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'app_secret')
                    ->passwordInput(['class' => 'form-control', 'placeholder' => 'Meta App Secret (optional)'])
                    ->label('Meta App Secret') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'verify_token')
                    ->textInput(['class' => 'form-control font-monospace', 'placeholder' => 'my-secret-verify-token'])
                    ->hint('Arbitrary string you choose — used to verify the webhook URL in Meta.')
                    ->label('Webhook Verify Token') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'webhook_secret')
                    ->passwordInput(['class' => 'form-control font-monospace', 'placeholder' => 'Used to verify HMAC-SHA256 signatures'])
                    ->hint('App Secret or a dedicated webhook secret. Leave blank to skip signature verification (not recommended).')
                    ->label('Webhook Secret') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($model, 'api_version')
                    ->textInput(['class' => 'form-control font-monospace'])
                    ->label('API Version') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($model, 'status')
                    ->dropDownList(['1' => 'Active', '0' => 'Inactive'], ['class' => 'form-select'])
                    ->label('Status') ?>
            </div>

        </div>

        <?php if (!$model->isNewRecord): ?>
        <div class="mt-4 p-3 bg-light rounded">
            <p class="mb-2 fw-600">Webhook URL for Meta App configuration:</p>
            <code class="d-block webhook-url-display">
                <?= Yii::$app->request->hostInfo ?>/webhook/whatsapp/<?= $model->id ?>
            </code>
            <p class="text-muted small mt-1">Set this in your Meta App → WhatsApp → Configuration → Webhook URL</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="card-footer form-footer">
        <?= Html::submitButton($model->isNewRecord ? 'Create Account' : 'Save Changes', ['class' => 'btn btn-primary']) ?>
        <a href="<?= \yii\helpers\Url::to(['/account/index']) ?>" class="btn btn-ghost">Cancel</a>
    </div>
</div>

<?php ActiveForm::end(); ?>
