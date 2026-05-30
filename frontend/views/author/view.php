<?php

declare(strict_types=1);

use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\web\View;

/**
 * @var View $this
 * @var common\models\Author $model
 * @var ActiveDataProvider $dataProvider
 */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="author-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($model->biography): ?>
        <div class="author-biography mb-4">
            <p><?= Html::encode($model->biography) ?></p>
        </div>
    <?php endif; ?>

    <h3>Books by this Author</h3>

    <div class="row">
        <?php foreach ($dataProvider->models as $book): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <?php if ($book->cover_image): ?>
                        <?= Html::img(Html::encode($book->cover_image), [
                            'class' => 'card-img-top',
                            'alt' => Html::encode($book->title),
                            'style' => 'height: 200px; object-fit: cover;',
                        ]) ?>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= Html::a(Html::encode($book->title), ['/book/view', 'id' => $book->id]) ?></h5>
                        <?php if ($book->year): ?>
                            <p class="card-text"><strong>Year:</strong> <?= Html::encode((string) $book->year) ?></p>
                        <?php endif; ?>
                        <?= Html::a('View', ['/book/view', 'id' => $book->id], ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?= \yii\widgets\LinkPager::widget([
        'pagination' => $dataProvider->pagination,
    ]) ?>
</div>
