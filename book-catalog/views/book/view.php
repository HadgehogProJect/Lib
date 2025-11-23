<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('updateBook')): ?>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can('deleteBook')): ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'year',
            'description:ntext',
            'isbn',
            [
                'attribute' => 'photo_path',
                'value' => $model->photo_path ? Yii::getAlias('@web/' . $model->photo_path) : null,
                'format' => ['image', ['width' => '100']], 
                'visible' => !empty($model->photo_path), 
            ],
            [
                'label' => 'Авторы',
                'value' => function ($model) {
                    $authors = [];
                    foreach ($model->authors as $author) {
                        $authors[] = Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]);
                    }
                    return implode(', ', $authors); 
                },
                'format' => 'raw',
            ],
        ],
    ]) ?>

    <h2>Связанные Авторы</h2>
    <?= GridView::widget([
        'dataProvider' => new \yii\data\ActiveDataProvider([
            'query' => $model->getAuthors(),
            'pagination' => false,
        ]),
        'layout' => "{items}",
        'columns' => [
            [
                'attribute' => 'full_name',
                'value' => function ($author) {
                    return Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]);
                },
                'format' => 'raw',
            ],
        ],
    ]) ?>
</div>