<?php

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var bool $lockRole */

use yii\helpers\Html;

$this->title = 'Edit: ' . Html::encode($model->getDisplayName());
?>
<div class="page-section">
    <div class="page-header">
        <h1 class="page-title"><?= Html::encode($this->title) ?></h1>
    </div>
    <?= $this->render('_form', ['model' => $model, 'lockRole' => $lockRole]) ?>
</div>
