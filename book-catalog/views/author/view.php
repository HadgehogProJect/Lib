<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView; 


$this->title = $model->full_name; 
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('updateAuthor')): ?>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can('deleteAuthor')): ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'full_name', 
        ],
    ]) ?>

    <h2>Книги этого автора</h2>
    <?php
    $booksDataProvider = new \yii\data\ActiveDataProvider([
        'query' => $model->getBooks(), 
        'pagination' => [
            'pageSize' => 10, 
        ],
        'sort' => [
            'defaultOrder' => [
                'year' => SORT_DESC, 
                'title' => SORT_ASC, 
            ]
        ],
    ]);
    ?>
    <?= GridView::widget([
        'dataProvider' => $booksDataProvider,
        'layout' => "{items}\n{pager}", 
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'], 
            'title',
            'year',  
            'isbn',
            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'book', 
                'template' => '{view}', 
                'visible' => Yii::$app->user->can('viewBook'),
            ],
        ],
    ]); ?>

    <?php if (Yii::$app->user->isGuest): ?>
    <h3>Подписаться на уведомления о новых книгах этого автора</h3>
    <?php $form = \yii\widgets\ActiveForm::begin([
            'action' => ['subscribe', 'id' => $model->id], 
            'method' => 'post',
        ]); ?>
    <?= $form->field(new \app\models\Subscription(), 'phone_number')->textInput(['maxlength' => true]) ?>
    <div class="form-group">
        <?= \yii\helpers\Html::submitButton('Подписаться', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php \yii\widgets\ActiveForm::end(); ?>
    <?php endif; ?>


</div>