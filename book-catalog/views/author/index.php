<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('createAuthor')): ?>
        <?= Html::a('Добавить автора', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'], 

            'id',
            'full_name',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}', 
                'visibleButtons' => [ 
                    'update' => function ($model, $key, $index) {
                        return Yii::$app->user->can('updateAuthor'); 
                    },
                    'delete' => function ($model, $key, $index) {
                        return Yii::$app->user->can('deleteAuthor'); 
                    },
                ],
            ],
        ],
    ]); ?>
</div>