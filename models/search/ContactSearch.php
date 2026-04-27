<?php

namespace app\models\search;

use app\models\Contact;
use yii\data\ActiveDataProvider;

class ContactSearch extends Contact
{
    public function rules(): array
    {
        return [
            [['id', 'account_id', 'is_blocked'], 'integer'],
            [['phone_number', 'display_name'], 'safe'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Contact::find()->with('account');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'  => ['defaultOrder' => ['created_at' => SORT_DESC]],
            'pagination' => ['pageSize' => 30],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['account_id' => $this->account_id])
              ->andFilterWhere(['is_blocked'  => $this->is_blocked])
              ->andFilterWhere(['like', 'phone_number', $this->phone_number])
              ->andFilterWhere(['like', 'display_name', $this->display_name]);

        return $dataProvider;
    }
}
