<?php

/** @var yii\web\View $this */
/** @var app\models\Label $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<?php $form = ActiveForm::begin(); ?>

<div class="card form-card" style="max-width:540px">
    <div class="card-body">

        <?= $form->field($model, 'name')
            ->textInput(['maxlength' => 100, 'class' => 'form-control', 'placeholder' => 'e.g. VIP Customer'])
            ->label('Label Name') ?>

        <div class="row g-3">
            <div class="col-md-5">
                <?= $form->field($model, 'color', [
                    'inputTemplate' => '<div class="color-picker-wrap">{input}<span class="color-preview" id="colorPreview" style="background:{value}"></span></div>',
                ])
                ->input('color', ['class' => 'form-control form-control-color', 'id' => 'colorInput'])
                ->label('Colour') ?>
            </div>
            <div class="col-md-7">
                <label class="form-label">Quick Colours</label>
                <div class="color-swatches">
                    <?php foreach (['#25D366','#3B82F6','#F59E0B','#EF4444','#8B5CF6','#F97316','#06B6D4','#84CC16','#EC4899','#6B7280'] as $hex): ?>
                        <span class="color-swatch" style="background:<?= $hex ?>" data-color="<?= $hex ?>"></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?= $form->field($model, 'description')
            ->textarea(['class' => 'form-control', 'rows' => 2, 'placeholder' => 'Optional description'])
            ->label('Description') ?>
    </div>

    <div class="card-footer form-footer">
        <?= Html::submitButton($model->isNewRecord ? 'Create Label' : 'Save Changes', ['class' => 'btn btn-primary']) ?>
        <a href="<?= \yii\helpers\Url::to(['/label/index']) ?>" class="btn btn-ghost">Cancel</a>
    </div>
</div>

<?php ActiveForm::end(); ?>

<script>
var colorInput = document.getElementById('colorInput');
document.querySelectorAll('.color-swatch').forEach(function(s) {
    s.addEventListener('click', function() {
        colorInput.value = this.dataset.color;
        colorInput.dispatchEvent(new Event('input'));
    });
});
</script>
