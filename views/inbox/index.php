<?php

/** @var yii\web\View $this */
/** @var app\models\search\ConversationSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\Label[] $labels */
/** @var app\models\User[] $agents */

use app\models\Conversation;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Inbox';
$params = Yii::$app->params;
?>

<div class="inbox-layout">

    <!-- ── Conversation list panel ───────────────────────────────────────── -->
    <div class="conv-panel" id="convPanel">
        <div class="conv-panel-header">
            <h2 class="conv-panel-title">Conversations</h2>
            <span class="conv-count" id="convCount"></span>
        </div>

        <!-- Filter tabs -->
        <div class="conv-tabs">
            <?php
            $statuses = ['' => 'All', 'open' => 'Open', 'pending' => 'Pending', 'resolved' => 'Resolved'];
            $activeStatus = $searchModel->status ?? '';
            ?>
            <?php foreach ($statuses as $val => $label): ?>
                <a href="<?= Url::current(['ConversationSearch[status]' => $val ?: null]) ?>"
                   class="conv-tab <?= $activeStatus === $val ? 'active' : '' ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Advanced filters -->
        <div class="conv-filters">
            <?php $form = \yii\widgets\ActiveForm::begin([
                'method'  => 'get',
                'action'  => Url::to(['/inbox/index']),
                'options' => ['class' => 'conv-filter-form', 'id' => 'filterForm'],
            ]); ?>

            <div class="filter-row">
                <input type="text" name="ConversationSearch[search]"
                       value="<?= Html::encode($searchModel->search ?? '') ?>"
                       class="form-control form-control-sm filter-search"
                       placeholder="Search name or phone…">

                <?= Html::dropDownList(
                    'ConversationSearch[label_id]',
                    $searchModel->label_id ?? '',
                    \yii\helpers\ArrayHelper::map($labels, 'id', 'name'),
                    ['prompt' => 'All labels', 'class' => 'form-select form-select-sm filter-select']
                ) ?>

                <?= Html::dropDownList(
                    'ConversationSearch[assigned_to]',
                    $searchModel->assigned_to ?? '',
                    \yii\helpers\ArrayHelper::map($agents, 'id', function($u) { return $u->getDisplayName(); }),
                    ['prompt' => 'All agents', 'class' => 'form-select form-select-sm filter-select']
                ) ?>

                <button type="submit" class="btn btn-sm btn-filter">Filter</button>
                <a href="<?= Url::to(['/inbox/index']) ?>" class="btn btn-sm btn-filter-clear">Clear</a>
            </div>

            <?php \yii\widgets\ActiveForm::end(); ?>
        </div>

        <!-- List (replaced every 5s via JS polling) -->
        <div class="conv-list" id="convList">
            <?= $this->render('_conversation_list', ['dataProvider' => $dataProvider]) ?>
        </div>
    </div>

    <!-- ── Empty detail pane ─────────────────────────────────────────────── -->
    <div class="chat-panel" id="chatPanel">
        <div class="chat-empty-state">
            <div class="empty-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity=".2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </div>
            <h3>Select a conversation</h3>
            <p>Click on any conversation to open it.</p>
        </div>
    </div>
</div>

<script>
(function () {
    var listEl       = document.getElementById('convList');
    var filterForm   = document.getElementById('filterForm');
    var refreshMs    = <?= (int)($params['listRefreshInterval'] ?? 5000) ?>;
    var baseUrl      = '<?= Url::to(['/inbox/index']) ?>';

    function refreshList() {
        var params = filterForm ? new URLSearchParams(new FormData(filterForm)).toString() : '';
        fetch(baseUrl + (params ? '?' + params : ''), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.text(); })
        .then(function(html) {
            var parser = new DOMParser();
            var doc    = parser.parseFromString(html, 'text/html');
            var fresh  = doc.getElementById('convList');
            if (fresh) {
                listEl.innerHTML = fresh.innerHTML;
            }
        })
        .catch(function() {});
    }

    setInterval(refreshList, refreshMs);
}());
</script>
