<?php
use yii\helpers\Html;
$this->title = 'Edit: ' . Html::encode($model->name);
?>
<div class="page-section">
    <div class="page-header"><h1 class="page-title"><?= Html::encode($this->title) ?></h1></div>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
