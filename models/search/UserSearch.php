<?php

namespace app\models\search;

use app\models\User;
use yii\data\ActiveDataProvider;

class UserSearch extends User
{
    public function rules(): array
    {
        return [
            [['id', 'status'], 'integer'],
            [['username', 'email', 'full_name', 'role'], 'safe'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = User::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'  => ['defaultOrder' => ['created_at' => SORT_DESC]],
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['status' => $this->status])
              ->andFilterWhere(['role'   => $this->role])
              ->andFilterWhere(['like', 'username',  $this->username])
              ->andFilterWhere(['like', 'email',     $this->email])
              ->andFilterWhere(['like', 'full_name', $this->full_name]);

        return $dataProvider;
    }
}
