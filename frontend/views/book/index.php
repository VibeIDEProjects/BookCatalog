<?php

declare(strict_types=1);

use common\models\Book;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\web\View;

/**
 * @var View $this
 * @var ActiveDataProvider $dataProvider
 */

$this->title = 'Books';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <?php foreach ($dataProvider->models as $model): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <?php if ($model->cover_image): ?>
                        <?= Html::img(Html::encode($model->cover_image), [
                            'class' => 'card-img-top',
                            'alt' => Html::encode($model->title),
                            'style' => 'height: 200px; object-fit: cover;',
                        ]) ?>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= Html::a(Html::encode($model->title), ['view', 'id' => $model->id]) ?></h5>
                        <p class="card-text">
                            <?php if ($model->year): ?>
                                <strong>Year:</strong> <?= Html::encode((string) $model->year) ?><br>
                            <?php endif; ?>
                            <strong>Authors:</strong> <?= Html::encode($model->getAuthorsString()) ?>
                        </p>
                        <?= Html::a('View', ['view', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?= \yii\widgets\LinkPager::widget([
        'pagination' => $dataProvider->pagination,
    ]) ?>
</div>
