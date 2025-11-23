<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Book;
use app\models\Author;

$this->title = 'Каталог Книг';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent">
        <h1 class="display-4"><?= Html::encode($this->title) ?></h1>

        <p class="lead">
            Добро пожаловать в интерактивный каталог книг.
        </p>
        <p>
            <?php if (Yii::$app->user->isGuest): ?>
            <?= Html::a('Просматривайте книги и авторов', ['book/index'], ['class' => 'btn btn-lg btn-outline-secondary']) ?>
            <?= Html::a('Войти', ['site/login'], ['class' => 'btn btn-lg btn-primary']) ?>
            <?= Html::a('Зарегистрироваться', ['site/signup'], ['class' => 'btn btn-lg btn-success']) ?>
            <?php else: ?>
            <?= Html::a('Просматривайте книги и авторов', ['book/index'], ['class' => 'btn btn-lg btn-outline-secondary']) ?>
            <?php if (Yii::$app->user->can('createBook') || Yii::$app->user->can('createAuthor')): ?>
            <?= Html::a('Добавить книгу', ['book/create'], ['class' => 'btn btn-lg btn-primary']) ?>
            <?= Html::a('Добавить автора', ['author/create'], ['class' => 'btn btn-lg btn-success']) ?>
            <?php endif; ?>
            <?php endif; ?>
        </p>
    </div>

    <div class="body-content">
        <div class="row">
            <div class="col-lg-6">
                <h2>Последние Книги</h2>
                <?php
                $latestBooks = Book::find()->orderBy(['id' => SORT_DESC])->limit(5)->all();
                ?>
                <?= GridView::widget([
                    'dataProvider' => new \yii\data\ArrayDataProvider([
                        'allModels' => $latestBooks,
                        'pagination' => false, 
                    ]),
                    'layout' => "{items}", 
                    'columns' => [
                        [
                            'attribute' => 'title',
                            'value' => function ($model) {
                                return Html::a(Html::encode($model->title), ['book/view', 'id' => $model->id], ['target' => '_blank']);
                            },
                            'format' => 'raw',
                        ],
                        'year',
                        [
                            'label' => 'Авторы',
                            'value' => function ($model) {
                                $authorNames = [];
                                foreach ($model->authors as $author) {
                                    $authorNames[] = Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id], ['target' => '_blank']);
                                }
                                return implode(', ', $authorNames);
                            },
                            'format' => 'raw',
                        ],
                    ],
                ]); ?>

                <p class="text-center">
                    <?= Html::a('Просмотреть все книги &raquo;', ['book/index'], ['class' => 'btn btn-outline-secondary']) ?>
                </p>
            </div>
            <div class="col-lg-6">
                <h2>Популярные Авторы</h2>
                <?php
                $popularAuthors = Author::find()->orderBy(['id' => SORT_ASC])->limit(5)->all();
                ?>
                <?= GridView::widget([
                    'dataProvider' => new \yii\data\ArrayDataProvider([
                        'allModels' => $popularAuthors,
                        'pagination' => false,
                    ]),
                    'layout' => "{items}",
                    'columns' => [
                        [
                            'attribute' => 'full_name',
                            'value' => function ($model) {
                                return Html::a(Html::encode($model->full_name), ['author/view', 'id' => $model->id], ['target' => '_blank']);
                            },
                            'format' => 'raw',
                        ],
                    ],
                ]); ?>

                <p class="text-center">
                    <?= Html::a('Просмотреть всех авторов &raquo;', ['author/index'], ['class' => 'btn btn-outline-secondary']) ?>
                </p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-12 text-center">
                <h3>Дополнительно</h3>
                <p>
                    <?= Html::a('ТОП 10 Авторов', ['report/top-authors'], ['class' => 'btn btn-info']) ?>
                    <?php if (Yii::$app->user->isGuest): ?>
                    <span class="text-muted">(Доступно всем)</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>