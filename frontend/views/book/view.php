<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\web\View;

/**
 * @var View $this
 * @var common\models\Book $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Books', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-md-4">
            <?php if ($model->cover_image): ?>
                <?= Html::img(Html::encode($model->cover_image), [
                    'class' => 'img-fluid',
                    'alt' => Html::encode($model->title),
                ]) ?>
            <?php else: ?>
                <div class="no-cover" style="width: 200px; height: 300px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; text-align: center;">
                    No cover
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <table class="table">
                <?php if ($model->year): ?>
                    <tr>
                        <th>Year:</th>
                        <td><?= Html::encode((string) $model->year) ?></td>
                    </tr>
                <?php endif; ?>
                <?php if ($model->isbn): ?>
                    <tr>
                        <th>ISBN:</th>
                        <td><?= Html::encode($model->isbn) ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <th>Authors:</th>
                    <td>
                        <?php foreach ($model->authors as $author): ?>
                            <?= Html::a(Html::encode($author->name), ['/author/view', 'id' => $author->id]) ?><br>
                        <?php endforeach; ?>
                    </td>
                </tr>
            </table>

            <?php if ($model->description): ?>
                <h4>Description</h4>
                <p><?= Html::encode($model->description) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
