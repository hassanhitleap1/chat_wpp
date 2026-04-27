<?php

/** @var yii\web\View $this */
/** @var app\models\Contact $contact */
/** @var app\models\Conversation[] $conversations */

use app\models\Conversation;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $contact->getDisplayName();
$color = 'hsl(' . (crc32($contact->phone_number) % 360) . ',55%,55%)';
?>

<div class="page-section">
    <div class="page-header">
        <h1 class="page-title"><?= Html::encode($this->title) ?></h1>
    </div>

    <div class="row g-4">
        <!-- Contact card -->
        <div class="col-md-4 col-lg-3">
            <div class="card contact-profile-card">
                <div class="contact-profile-hero" style="background: linear-gradient(135deg, <?= $color ?>33, <?= $color ?>11)">
                    <div class="contact-profile-avatar" style="background: <?= $color ?>">
                        <?= Html::encode($contact->getInitials()) ?>
                    </div>
                </div>
                <div class="card-body text-center">
                    <h3 class="contact-profile-name"><?= Html::encode($contact->getDisplayName()) ?></h3>
                    <div class="contact-profile-phone">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <?= Html::encode($contact->phone_number) ?>
                    </div>
                    <?php if ($contact->is_blocked): ?>
                        <span class="status-badge status-banned mt-2 d-inline-block">Blocked</span>
                    <?php endif; ?>
                </div>
                <ul class="list-group list-group-flush contact-meta-list">
                    <?php if ($contact->account): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">Account</span>
                        <span class="small fw-500"><?= Html::encode($contact->account->name) ?></span>
                    </li>
                    <?php endif; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">First Contact</span>
                        <span class="small"><?= date('d M Y', $contact->created_at) ?></span>
                    </li>
                    <?php if ($contact->last_seen_at): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">Last Seen</span>
                        <span class="small"><?= date('d M Y H:i', $contact->last_seen_at) ?></span>
                    </li>
                    <?php endif; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">Conversations</span>
                        <span class="small fw-600"><?= count($conversations) ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Conversation history -->
        <div class="col-md-8 col-lg-9">
            <h4 class="section-subtitle">Conversation History</h4>
            <?php if (empty($conversations)): ?>
                <div class="empty-state">No conversations yet.</div>
            <?php else: ?>
                <?php foreach ($conversations as $conv): ?>
                    <?php
                    $lastMsg = $conv->lastMessage;
                    $preview = $lastMsg ? mb_substr($lastMsg->body ?? ucfirst($lastMsg->type), 0, 80) : 'No messages';
                    ?>
                    <a href="<?= Url::to(['/inbox/view', 'id' => $conv->id]) ?>" class="conv-history-card">
                        <div class="conv-history-meta">
                            <span class="<?= $conv->getStatusBadgeClass() ?> status-badge"><?= $conv->getStatusLabel() ?></span>
                            <?php if ($conv->account): ?>
                                <span class="text-muted small"><?= Html::encode($conv->account->name) ?></span>
                            <?php endif; ?>
                            <span class="text-muted small ms-auto">
                                <?= $conv->last_message_at ? date('d M Y', $conv->last_message_at) : date('d M Y', $conv->created_at) ?>
                            </span>
                        </div>
                        <div class="conv-history-preview"><?= Html::encode($preview) ?></div>
                        <?php if (!empty($conv->labels)): ?>
                            <div class="mt-1">
                                <?php foreach ($conv->labels as $lbl): ?>
                                    <span class="conv-label-chip" style="background:<?= Html::encode($lbl->color) ?>20;color:<?= Html::encode($lbl->color) ?>;border-color:<?= Html::encode($lbl->color) ?>40">
                                        <?= Html::encode($lbl->name) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
