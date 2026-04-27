<?php

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'New User';
?>
<div class="page-section">
    <div class="page-header">
        <h1 class="page-title"><?= $this->title ?></h1>
    </div>
    <?= $this->render('_form', ['model' => $model, 'lockRole' => false]) ?>
</div>
