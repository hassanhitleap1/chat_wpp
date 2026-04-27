<?php

/** @var yii\web\View $this */
/** @var app\models\Conversation $conversation */
/** @var app\models\Message[] $messages */
/** @var app\models\ConversationNote[] $notes */
/** @var app\models\Label[] $labels */
/** @var app\models\User[] $agents */

use app\models\Message;
use yii\helpers\Html;
use yii\helpers\Url;

$contact     = $conversation->contact;
$assignedAgent = $conversation->assignedAgent;
$convLabels  = $conversation->labels;
$lastMsgId   = !empty($messages) ? end($messages)->id : 0;
$canSend     = Yii::$app->user->can('messages.send');
$canAssign   = Yii::$app->user->can('conversations.assign');
$params      = Yii::$app->params;

$this->title = $contact ? $contact->getDisplayName() : 'Conversation #' . $conversation->id;
?>

<div class="chat-view">

    <!-- ── Chat top bar ──────────────────────────────────────────────────── -->
    <div class="chat-header">
        <a href="<?= Url::to(['/inbox/index']) ?>" class="chat-back d-lg-none">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15,18 9,12 15,6"/></svg>
        </a>

        <div class="chat-header-contact">
            <div class="chat-avatar" style="background: hsl(<?= $contact ? crc32($contact->phone_number) % 360 : 200 ?>,55%,55%)">
                <?= $contact ? Html::encode($contact->getInitials()) : '?' ?>
            </div>
            <div class="chat-contact-info">
                <div class="chat-contact-name"><?= Html::encode($this->title) ?></div>
                <div class="chat-contact-phone"><?= $contact ? Html::encode($contact->phone_number) : '' ?></div>
            </div>
        </div>

        <div class="chat-header-actions">
            <!-- Status buttons -->
            <?php foreach (['open' => 'Open', 'pending' => 'Pending', 'resolved' => 'Resolved'] as $s => $sl): ?>
                <button class="btn btn-xs status-btn <?= $conversation->status === $s ? 'active status-' . $s : '' ?>"
                        data-action="update-status"
                        data-conversation-id="<?= $conversation->id ?>"
                        data-status="<?= $s ?>">
                    <?= $sl ?>
                </button>
            <?php endforeach; ?>

            <!-- Assign dropdown -->
            <?php if ($canAssign): ?>
            <div class="dropdown">
                <button class="btn btn-xs btn-assign dropdown-toggle" data-bs-toggle="dropdown">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <?= $assignedAgent ? Html::encode($assignedAgent->getDisplayName()) : 'Unassigned' ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item assign-item" data-agent-id="" href="#">Unassign</a></li>
                    <?php foreach ($agents as $agent): ?>
                        <li>
                            <a class="dropdown-item assign-item <?= $assignedAgent && $assignedAgent->id === $agent->id ? 'active' : '' ?>"
                               data-agent-id="<?= $agent->id ?>" href="#">
                                <?= Html::encode($agent->getDisplayName()) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Label manager -->
            <div class="dropdown">
                <button class="btn btn-xs btn-label dropdown-toggle" data-bs-toggle="dropdown">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    Labels
                </button>
                <div class="dropdown-menu label-dropdown dropdown-menu-end p-2" style="min-width:200px">
                    <?php foreach ($labels as $lbl): ?>
                        <?php $attached = in_array($lbl->id, array_column($convLabels, 'id')); ?>
                        <div class="label-toggle-item <?= $attached ? 'attached' : '' ?>"
                             data-label-id="<?= $lbl->id ?>"
                             data-attached="<?= $attached ? '1' : '0' ?>">
                            <span class="label-dot" style="background:<?= Html::encode($lbl->color) ?>"></span>
                            <?= Html::encode($lbl->name) ?>
                            <?php if ($attached): ?>
                                <svg class="label-check ms-auto" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,17 4,12"/></svg>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Attached labels row -->
    <?php if (!empty($convLabels)): ?>
    <div class="chat-labels-row" id="chatLabelsRow">
        <?php foreach ($convLabels as $lbl): ?>
            <span class="label-tag" data-label-id="<?= $lbl->id ?>" style="background:<?= Html::encode($lbl->color) ?>20;color:<?= Html::encode($lbl->color) ?>;border-color:<?= Html::encode($lbl->color) ?>40">
                <?= Html::encode($lbl->name) ?>
                <span class="label-remove" data-label-id="<?= $lbl->id ?>">×</span>
            </span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- ── Message area ───────────────────────────────────────────────────── -->
    <div class="chat-messages" id="chatMessages">
        <?php foreach ($messages as $msg): ?>
            <?php if ($msg->isNote()): ?>
                <div class="msg-note">
                    <div class="msg-note-inner">
                        <span class="msg-note-icon">📝</span>
                        <div class="msg-note-body"><?= nl2br(Html::encode($msg->body)) ?></div>
                        <div class="msg-note-meta">Internal note · <?= date('H:i d M', $msg->created_at) ?></div>
                    </div>
                </div>
            <?php elseif ($msg->isInbound()): ?>
                <div class="msg-row msg-inbound" data-id="<?= $msg->id ?>">
                    <div class="msg-bubble msg-bubble-in">
                        <?php if ($msg->type === 'image' && $msg->media_url): ?>
                            <img src="<?= Html::encode($msg->media_url) ?>" class="msg-media-img" loading="lazy">
                        <?php elseif ($msg->type === 'audio' && $msg->media_url): ?>
                            <audio controls class="msg-audio"><source src="<?= Html::encode($msg->media_url) ?>"></audio>
                        <?php elseif ($msg->type === 'document' && $msg->media_url): ?>
                            <a href="<?= Html::encode($msg->media_url) ?>" target="_blank" class="msg-doc-link">📄 Download Document</a>
                        <?php else: ?>
                            <div class="msg-text"><?= nl2br(Html::encode($msg->body ?? '')) ?></div>
                        <?php endif; ?>
                        <div class="msg-meta"><?= date('H:i', $msg->created_at) ?></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="msg-row msg-outbound" data-id="<?= $msg->id ?>">
                    <div class="msg-bubble msg-bubble-out">
                        <?php if ($msg->type === 'image' && $msg->media_url): ?>
                            <img src="<?= Html::encode($msg->media_url) ?>" class="msg-media-img" loading="lazy">
                        <?php else: ?>
                            <div class="msg-text"><?= nl2br(Html::encode($msg->body ?? '')) ?></div>
                        <?php endif; ?>
                        <div class="msg-meta">
                            <?= date('H:i', $msg->created_at) ?>
                            <span class="msg-status"><?= $msg->getStatusIcon() ?></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!-- ── Notes section ─────────────────────────────────────────────────── -->
    <?php if (!empty($notes)): ?>
    <div class="notes-section" id="notesSection">
        <div class="notes-header">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Internal Notes
        </div>
        <div id="notesList">
            <?php foreach ($notes as $note): ?>
                <div class="note-item" id="note-<?= $note->id ?>">
                    <div class="note-author-avatar">
                        <?= Html::encode($note->author ? $note->author->getInitials() : '?') ?>
                    </div>
                    <div class="note-content">
                        <div class="note-header">
                            <strong><?= Html::encode($note->author ? $note->author->getDisplayName() : 'Unknown') ?></strong>
                            <span class="note-time"><?= date('H:i d M', $note->created_at) ?></span>
                            <?php if (Yii::$app->user->can('notes.delete')): ?>
                                <button class="note-delete-btn" data-note-id="<?= $note->id ?>" title="Delete note">×</button>
                            <?php endif; ?>
                        </div>
                        <div class="note-body"><?= nl2br(Html::encode($note->body)) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- ── Input area ────────────────────────────────────────────────────── -->
    <?php if ($canSend): ?>
    <div class="chat-input-area" id="chatInputArea">
        <div class="input-mode-toggle">
            <button class="mode-btn active" id="modeMsgBtn" data-mode="message">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Message
            </button>
            <button class="mode-btn" id="modeNoteBtn" data-mode="note">
                📝 Note
            </button>
        </div>

        <div class="input-row">
            <textarea id="msgTextarea"
                      class="form-control msg-textarea"
                      placeholder="Type a message… (Ctrl+Enter to send)"
                      rows="1"
                      maxlength="4096"></textarea>
            <button class="btn btn-send" id="sendBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22,2 15,22 11,13 2,9"/></svg>
            </button>
        </div>
        <div class="input-hint">Ctrl+Enter to send · Enter for new line</div>
    </div>
    <?php endif; ?>
</div>

<script>
(function () {
    var convId      = <?= $conversation->id ?>;
    var lastId      = <?= $lastMsgId ?>;
    var pollMs      = <?= (int)($params['pollingInterval'] ?? 3000) ?>;
    var canSend     = <?= $canSend ? 'true' : 'false' ?>;
    var sendUrl     = '<?= Url::to(['/inbox/send',          'id' => $conversation->id]) ?>';
    var pollUrl     = '<?= Url::to(['/inbox/poll',          'id' => $conversation->id]) ?>';
    var assignUrl   = '<?= Url::to(['/inbox/assign',        'id' => $conversation->id]) ?>';
    var statusUrl   = '<?= Url::to(['/inbox/update-status', 'id' => $conversation->id]) ?>';
    var addLabelUrl = '<?= Url::to(['/inbox/add-label',     'id' => $conversation->id]) ?>';
    var rmLabelUrl  = '<?= Url::to(['/inbox/remove-label',  'id' => $conversation->id]) ?>';
    var addNoteUrl  = '<?= Url::to(['/inbox/add-note',      'id' => $conversation->id]) ?>';
    var csrf        = '<?= Yii::$app->request->csrfToken ?>';

    var messagesEl = document.getElementById('chatMessages');
    var textarea   = document.getElementById('msgTextarea');
    var sendBtn    = document.getElementById('sendBtn');
    var isNoteMode = false;

    // Auto-scroll to bottom
    function scrollBottom() { messagesEl.scrollTop = messagesEl.scrollHeight; }
    scrollBottom();

    // ── Mode toggle ───────────────────────────────────────────────────────
    document.getElementById('modeMsgBtn')?.addEventListener('click', function() {
        isNoteMode = false;
        this.classList.add('active');
        document.getElementById('modeNoteBtn').classList.remove('active');
        textarea.placeholder = 'Type a message… (Ctrl+Enter to send)';
        document.getElementById('chatInputArea').classList.remove('note-mode');
    });
    document.getElementById('modeNoteBtn')?.addEventListener('click', function() {
        isNoteMode = true;
        this.classList.add('active');
        document.getElementById('modeMsgBtn').classList.remove('active');
        textarea.placeholder = 'Write an internal note…';
        document.getElementById('chatInputArea').classList.add('note-mode');
    });

    // ── Auto-resize textarea ──────────────────────────────────────────────
    textarea?.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 120) + 'px';
    });

    // ── Send on Ctrl+Enter ────────────────────────────────────────────────
    textarea?.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'Enter') { e.preventDefault(); doSend(); }
    });
    sendBtn?.addEventListener('click', doSend);

    function doSend() {
        var body = textarea.value.trim();
        if (!body) return;

        var url = isNoteMode ? addNoteUrl : sendUrl;

        fetch(url, {
            method : 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': csrf },
            body   : '_csrf=' + encodeURIComponent(csrf) + '&body=' + encodeURIComponent(body)
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                textarea.value = '';
                textarea.style.height = 'auto';
                if (!isNoteMode) {
                    appendMessage(res.data);
                } else {
                    appendNote(res.data);
                }
            } else {
                alert(res.message || 'Failed to send.');
            }
        });
    }

    function appendMessage(d) {
        var html = '<div class="msg-row msg-outbound" data-id="' + d.id + '">' +
            '<div class="msg-bubble msg-bubble-out">' +
            '<div class="msg-text">' + escHtml(d.body) + '</div>' +
            '<div class="msg-meta">' + d.time + ' <span class="msg-status">🕐</span></div>' +
            '</div></div>';
        messagesEl.insertAdjacentHTML('beforeend', html);
        lastId = d.id;
        scrollBottom();
    }

    function appendNote(d) {
        var section = document.getElementById('notesSection') || createNotesSection();
        var list    = document.getElementById('notesList');
        var html    = '<div class="note-item" id="note-' + d.id + '">' +
            '<div class="note-author-avatar">' + escHtml(d.initials) + '</div>' +
            '<div class="note-content"><div class="note-header"><strong>' + escHtml(d.author_name) + '</strong>' +
            '<span class="note-time">' + d.time + '</span></div>' +
            '<div class="note-body">' + escHtml(d.body).replace(/\n/g,'<br>') + '</div></div></div>';
        list.insertAdjacentHTML('beforeend', html);
    }

    function createNotesSection() {
        var el = document.createElement('div');
        el.className = 'notes-section';
        el.id = 'notesSection';
        el.innerHTML = '<div class="notes-header">📝 Internal Notes</div><div id="notesList"></div>';
        document.getElementById('chatInputArea').before(el);
        return el;
    }

    // ── Polling ───────────────────────────────────────────────────────────
    function poll() {
        fetch(pollUrl + '&last_id=' + lastId)
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success && res.data.messages.length) {
                res.data.messages.forEach(function(m) {
                    if (!document.querySelector('[data-id="' + m.id + '"]')) {
                        var cls  = m.direction === 'outbound' ? 'msg-outbound' : 'msg-inbound';
                        var bcls = m.direction === 'outbound' ? 'msg-bubble-out' : 'msg-bubble-in';
                        var html = '<div class="msg-row ' + cls + '" data-id="' + m.id + '">' +
                            '<div class="msg-bubble ' + bcls + '">' +
                            '<div class="msg-text">' + escHtml(m.body || '') + '</div>' +
                            '<div class="msg-meta">' + m.time +
                            (m.direction === 'outbound' ? ' <span class="msg-status">' + m.status_icon + '</span>' : '') +
                            '</div></div></div>';
                        messagesEl.insertAdjacentHTML('beforeend', html);
                        lastId = m.id;
                    }
                });
                scrollBottom();
            }
        })
        .catch(function(){});
    }

    setInterval(poll, pollMs);

    // ── Status update ─────────────────────────────────────────────────────
    document.querySelectorAll('[data-action="update-status"]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var status = this.dataset.status;
            fetch(statusUrl, {
                method : 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': csrf },
                body   : '_csrf=' + encodeURIComponent(csrf) + '&status=' + encodeURIComponent(status)
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    document.querySelectorAll('.status-btn').forEach(function(b) { b.classList.remove('active','status-open','status-pending','status-resolved'); });
                    btn.classList.add('active', 'status-' + status);
                }
            });
        });
    });

    // ── Assign ────────────────────────────────────────────────────────────
    document.querySelectorAll('.assign-item').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            var agentId = this.dataset.agentId;
            fetch(assignUrl, {
                method : 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': csrf },
                body   : '_csrf=' + encodeURIComponent(csrf) + '&agent_id=' + encodeURIComponent(agentId)
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    document.querySelector('.btn-assign').textContent = res.data.agent_name + ' ▾';
                }
            });
        });
    });

    // ── Label toggle ──────────────────────────────────────────────────────
    document.querySelectorAll('.label-toggle-item').forEach(function(item) {
        item.addEventListener('click', function() {
            var labelId  = this.dataset.labelId;
            var attached = this.dataset.attached === '1';
            var url      = attached ? rmLabelUrl : addLabelUrl;
            fetch(url, {
                method : 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': csrf },
                body   : '_csrf=' + encodeURIComponent(csrf) + '&label_id=' + encodeURIComponent(labelId)
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) { location.reload(); }
            });
        });
    });

    // ── Note delete ───────────────────────────────────────────────────────
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.note-delete-btn');
        if (!btn) return;
        var noteId = btn.dataset.noteId;
        var deleteUrl = '<?= Url::to(['/inbox/delete-note', 'noteId' => 0]) ?>'.replace('/0', '/' + noteId);
        fetch(deleteUrl, {
            method : 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': csrf },
            body   : '_csrf=' + encodeURIComponent(csrf)
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                var el = document.getElementById('note-' + noteId);
                if (el) el.remove();
            }
        });
    });

    function escHtml(s) {
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
}());
</script>
