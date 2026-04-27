<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\Conversation[] $conversations */

use app\models\Conversation;
use yii\helpers\Html;
use yii\helpers\Url;

$conversations = $dataProvider->getModels();
?>

<?php if (empty($conversations)): ?>
    <div class="conv-empty">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".3"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <p>No conversations found</p>
    </div>
<?php else: ?>
    <?php foreach ($conversations as $conv): ?>
        <?php
        $contact     = $conv->contact;
        $lastMessage = $conv->lastMessage;
        $initials    = $contact ? $contact->getInitials() : '?';
        $name        = $contact ? Html::encode($contact->getDisplayName()) : 'Unknown';
        $phone       = $contact ? Html::encode($contact->phone_number) : '';
        $preview     = '';
        if ($lastMessage) {
            $preview = $lastMessage->type === 'text'
                ? Html::encode(mb_substr($lastMessage->body ?? '', 0, 60))
                : '📎 ' . ucfirst($lastMessage->type);
        }
        $time = $conv->last_message_at ? date('H:i', $conv->last_message_at) : '';
        if ($conv->last_message_at && date('d', $conv->last_message_at) !== date('d')) {
            $time = date('d M', $conv->last_message_at);
        }
        ?>
        <a href="<?= Url::to(['/inbox/view', 'id' => $conv->id]) ?>" class="conv-item <?= $conv->unread_count > 0 ? 'unread' : '' ?>" data-id="<?= $conv->id ?>">
            <div class="conv-avatar" style="background: <?= $contact ? 'hsl(' . (crc32($contact->phone_number) % 360) . ',55%,55%)' : '#64748b' ?>">
                <?= $initials ?>
                <?php if ($conv->status === 'resolved'): ?>
                    <span class="conv-avatar-badge resolved">✓</span>
                <?php elseif ($conv->status === 'pending'): ?>
                    <span class="conv-avatar-badge pending"></span>
                <?php endif; ?>
            </div>

            <div class="conv-body">
                <div class="conv-row1">
                    <span class="conv-name"><?= $name ?></span>
                    <span class="conv-time"><?= $time ?></span>
                </div>
                <div class="conv-row2">
                    <span class="conv-preview"><?= $preview ?: '<span class="text-muted">No messages yet</span>' ?></span>
                    <?php if ($conv->unread_count > 0): ?>
                        <span class="conv-unread"><?= $conv->unread_count > 99 ? '99+' : $conv->unread_count ?></span>
                    <?php endif; ?>
                </div>
                <?php if (!empty($conv->labels)): ?>
                    <div class="conv-labels">
                        <?php foreach (array_slice($conv->labels, 0, 3) as $label): ?>
                            <span class="conv-label-chip" style="background:<?= Html::encode($label->color) ?>20;color:<?= Html::encode($label->color) ?>;border-color:<?= Html::encode($label->color) ?>40">
                                <?= Html::encode($label->name) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </a>
    <?php endforeach; ?>

    <?php if ($dataProvider->pagination && $dataProvider->pagination->pageCount > 1): ?>
        <div class="conv-pagination">
            <?= \yii\widgets\LinkPager::widget([
                'pagination'   => $dataProvider->pagination,
                'options'      => ['class' => 'pagination pagination-sm justify-content-center mb-0'],
                'linkOptions'  => ['class' => 'page-link'],
                'activePageCssClass' => 'active',
            ]) ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
