<?php

declare(strict_types=1);

use common\models\Author;
use yii\helpers\Html;
use yii\web\View;

/**
 * @var View $this
 * @var Author[] $authors
 */

$this->title = 'Top 10 Authors';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="author-top">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <?php $position = 1; foreach ($authors as $author): ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <span class="badge bg-primary" style="font-size: 1.5rem;">#<?= $position ?></span>
                            </div>
                            <div>
                                <h5 class="card-title mb-1"><?= Html::a(Html::encode($author->name), ['view', 'id' => $author->id]) ?></h5>
                                <p class="card-text text-muted">
                                    <?= $author->getBooksCount() ?> book(s)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php $position++; endforeach; ?>
    </div>
</div>
