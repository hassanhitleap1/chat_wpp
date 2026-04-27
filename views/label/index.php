<?php

/** @var yii\web\View $this */
/** @var app\models\Label[] $labels */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Labels';
?>

<div class="page-section">
    <div class="page-header">
        <div>
            <h1 class="page-title">Labels</h1>
            <p class="page-subtitle">Organise conversations with colour-coded labels.</p>
        </div>
        <a href="<?= Url::to(['/label/create']) ?>" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New Label
        </a>
    </div>

    <?php if (empty($labels)): ?>
        <div class="empty-state">
            <p>No labels yet. Create your first label to organise conversations.</p>
        </div>
    <?php else: ?>
        <div class="label-grid">
            <?php foreach ($labels as $label): ?>
                <div class="label-card">
                    <div class="label-card-header" style="background: <?= Html::encode($label->color) ?>18; border-left: 4px solid <?= Html::encode($label->color) ?>">
                        <div class="label-color-dot" style="background: <?= Html::encode($label->color) ?>"></div>
                        <h3 class="label-card-name"><?= Html::encode($label->name) ?></h3>
                        <span class="label-card-count"><?= $label->getConversationCount() ?> conversations</span>
                    </div>
                    <?php if ($label->description): ?>
                        <div class="label-card-desc"><?= Html::encode($label->description) ?></div>
                    <?php endif; ?>
                    <div class="label-card-actions">
                        <a href="<?= Url::to(['/label/update', 'id' => $label->id]) ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                        <?= Html::a('Delete', ['/label/delete', 'id' => $label->id], [
                            'class'        => 'btn btn-xs btn-outline-danger',
                            'data-method'  => 'post',
                            'data-confirm' => "Delete label '{$label->name}'? It will be removed from all conversations.",
                        ]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
