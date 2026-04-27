<?php

namespace app\models\search;

use app\models\Conversation;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

class ConversationSearch extends Conversation
{
    public ?string $search       = null;
    public ?int    $label_id     = null;

    public function rules(): array
    {
        return [
            [['id', 'account_id', 'assigned_to', 'label_id'], 'integer'],
            [['status', 'search'], 'safe'],
        ];
    }

    public function search(array $params, array $accountIds = []): ActiveDataProvider
    {
        $query = Conversation::find()
            ->with(['contact', 'assignedAgent', 'labels', 'lastMessage'])
            ->where(['is_archived' => 0]);

        if (!empty($accountIds)) {
            $query->andWhere(['account_id' => $accountIds]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'  => ['defaultOrder' => ['last_message_at' => SORT_DESC]],
            'pagination' => ['pageSize' => 30],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['{{%conversations}}.account_id' => $this->account_id])
              ->andFilterWhere(['{{%conversations}}.assigned_to' => $this->assigned_to])
              ->andFilterWhere(['{{%conversations}}.status'      => $this->status]);

        if ($this->search) {
            $query->joinWith('contact')
                  ->andWhere(['or',
                      ['like', '{{%contacts}}.display_name', $this->search],
                      ['like', '{{%contacts}}.phone_number', $this->search],
                  ]);
        }

        if ($this->label_id) {
            $query->innerJoin('{{%conversation_labels}} cl', 'cl.conversation_id = {{%conversations}}.id AND cl.label_id = :lid', [':lid' => $this->label_id]);
        }

        return $dataProvider;
    }
}
