<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Users;

class UsersController extends Controller{
    // public $layout = false;

    public function actionIndex(){
        $search = Yii::$app->request->get('search');
        $sort = Yii::$app->request->get('sort');
        
        $query = Users::find();
        
        // Поиск по имени
        if (!empty($search)) {
            $query->andWhere(['like', 'name', $search]);
        }
        
        // Сортировка
        switch($sort){
            case 'name':
                $query->orderBy('name ASC');
                break;
            case 'name_desc':
                $query->orderBy('name DESC');
                break;
            case 'email':
                $query->orderBy('email ASC');
                break;
            case 'email_desc':
                $query->orderBy('email DESC');
                break;
        }
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    // Добавление пользователя
    public function actionCreate(){
        $model = new Users();
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }
        
        return $this->render('entry', ['model' => $model]);
    }

    // Действие обновления данных пользователя
    public function actionUpdate($id){
        $model = Users::findOne($id);
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }
        
        return $this->render('entry', ['model' => $model]);
    }

    // Действие по удалению пользователя
    public function actionDelete($id){
        Users::findOne($id)->delete();

        return $this->redirect(['index']);
    }

}