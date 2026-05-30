<?php

declare(strict_types=1);

use common\models\Author;
use yii\helpers\ArrayHelper;
use yii\web\View;

/**
 * @var View $this
 * @var common\models\Book $model
 * @var array $selectedAuthors
 */

$authors = ArrayHelper::map(Author::find()->orderByName()->all(), 'id', 'name');
?>

<div class="book-form">
    <?php $form = \yii\widgets\ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'year')->textInput() ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'cover_image')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <label>Authors</label>
        <?= \yii\helpers\Html::checkboxList('authors', $selectedAuthors, $authors, [
            'separator' => '<br>',
        ]) ?>
    </div>

    <div class="form-group">
        <?= \yii\helpers\Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php \yii\widgets\ActiveForm::end(); ?>
</div>
