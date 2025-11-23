<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Author; 

?>

<div class="book-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'year')->textInput(['type' => 'number']) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'photo_path')->fileInput() ?>

    <?php

    $authorsList = Author::find()->select(['full_name', 'id'])->indexBy('id')->column();

    $currentIdsArray = isset($currentAuthorIds) ? $currentAuthorIds : [];

    echo $form->field($model, 'author_ids')->checkboxList($authorsList, [
        'item' => function($index, $label, $name, $checked, $value) use ($currentIdsArray) {
            $isChecked = in_array($value, $currentIdsArray);
            $checked = $isChecked || $checked;
            return Html::checkbox($name, $checked, ['value' => $value]) . Html::label($label, null);
        }
    ]);
    ?>


    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>