<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\ListView;
?>
<h1>Пользователи</h1>
<?= Html::a('Добавить пользователя', ['create'], ['class' => 'btn btn-success']) ?>

<div style="margin: 10px 0;">
    <?php $form = ActiveForm::begin([
        'method' => 'get',
        'action' => ['index'],
        'options' => ['style' => 'display: inline;']
    ]); ?>
    
    <strong>Сортировать:</strong>
    <?= Html::dropDownList('sort', Yii::$app->request->get('sort'), [
        '' => 'Без сортировки',
        'name' => 'Имя А-Я',
        'name_desc' => 'Имя Я-А', 
        'email' => 'Email А-Я',
        'email_desc' => 'Email Я-А'
    ], [
        'onchange' => 'this.form.submit()',
        'class' => 'form-control',
        'style' => 'display: inline-block; width: auto; margin-left: 10px;'
    ]) ?>
    
    <?php ActiveForm::end(); ?>
</div>

<!-- Простой поиск по имени -->
<div style="margin: 15px 0;">
    <?= Html::beginForm(['users/index'], 'get') ?>
        
        <label>Поиск по имени:</label>
        <input type="text" name="search" value="<?= Yii::$app->request->get('search') ?>" 
               placeholder="Введите имя">
        <button type="submit" class="btn btn-primary">Найти</button>
        <?= Html::a('Сбросить', ['index'], ['class' => 'btn btn-default']) ?>
        
        <!-- Сохраняем параметр сортировки -->
        <?php if ($sort = Yii::$app->request->get('sort')): ?>
            <input type="hidden" name="sort" value="<?= $sort ?>">
        <?php endif; ?>
        
    <?= Html::endForm() ?>
</div>

<div style="border: 1px solid #ddd; padding: 10px; margin-top: 20px;">

    <h3>Список пользователей:</h3>

    <?php $counter = 1 ?>
    <?php foreach ($dataProvider->getModels() as $user): ?>
        <div style="padding: 8px; border-bottom: 1px solid #eee;">
            <strong><?= $counter++ ?>. <?= Html::encode($user->name) ?></strong><br>
            Email: <?= Html::encode($user->email) ?> | 
            Телефон: <?= Html::encode($user->phone) ?>
            
            <div style="margin-top: 5px;">
                <?= Html::a('Редактировать', ['update', 'id' => $user->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('Удалить', ['delete', 'id' => $user->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => ['confirm' => 'Удалить?', 'method' => 'post'],
                ]) ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?= \yii\widgets\LinkPager::widget([
        'pagination' => $dataProvider->pagination,
    ]) ?>
</div>