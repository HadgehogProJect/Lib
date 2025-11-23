<?php

use yii\helpers\Html;

$this->title = 'ТОП 10 Авторов за ' . $year;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-top-authors">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!empty($topAuthors)): ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Место</th>
                <th>ФИО Автора</th>
                <th>Количество книг за <?= $year ?> год</th>
            </tr>
        </thead>
        <tbody>
            <?php $rank = 1; ?>
            <?php foreach ($topAuthors as $authorData): ?>
            <tr>
                <td><?= $rank++ ?></td>
                <td><?= Html::encode($authorData['full_name']) ?></td>
                <td><?= (int)$authorData['book_count'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>За <?= $year ?> год не найдено авторов с опубликованными книгами.</p>
    <?php endif; ?>
    <div class="row">
        <div class="col-md-6">
            <?php $form = \yii\widgets\ActiveForm::begin([
                'method' => 'get',
                'action' => ['report/top-authors'], 
            ]); ?>

            <?= $form->field(new \yii\base\DynamicModel(['year' => $year]), 'year')->input('number', ['min' => 1900, 'max' => date('Y')]) ?>

            <div class="form-group">
                <?= Html::submitButton('Показать отчет за год', ['class' => 'btn btn-primary']) ?>
            </div>
            <?php \yii\widgets\ActiveForm::end(); ?>
        </div>
    </div>

</div>