<?php

namespace app\models;

use yii\db\ActiveRecord;

class Users extends ActiveRecord
{
    public function rules()
    {
        return [
            [['name', 'email', 'phone'], 'required'],
            [['name', 'email', 'phone'], 'string'],
            ['email', 'email'],
        ];
    }

    public function search($params){
        $query = Users::find();
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        // $query->andFilterWhere(['like', 'name', $this->name])
            // ->orFilterWhere(['like', 'email', $this->name]);

        // Поиск по имени с точным совпадением
        $query->andFilterWhere(['like', 'name', $this->name]);
        
        return $dataProvider;
    }
}