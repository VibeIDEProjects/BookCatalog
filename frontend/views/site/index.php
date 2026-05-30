<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Book Catalog';

$css = <<<CSS
.card { 
    transition: transform 0.2s; 
    background-color: transparent !important;
    border-color: rgba(255,255,255,0.1);
}
.card:hover { transform: translateY(-5px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
.card-img-top { height: 200px; object-fit: cover; }
.card-body { background-color: transparent; }
.card-footer { background-color: transparent !important; border-top-color: rgba(255,255,255,0.1); }
.jumbotron { background-color: transparent !important; }
CSS;
$this->registerCss($css);
?>

<div class="container mt-4">
    <div class="jumbotron bg-light p-5 mb-4 rounded">
        <h1 class="display-4">📚 Book Catalog</h1>
        <p class="lead">Discover amazing books and authors</p>
        <hr class="my-4">
        <p>Explore our collection of books from classic literature to modern bestsellers.</p>
        <a class="btn btn-primary btn-lg" href="<?= Url::to(['book/index']) ?>">Browse Books</a>
        <a class="btn btn-outline-secondary btn-lg" href="<?= Url::to(['author/index']) ?>">View Authors</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">📖 Books</h5>
                    <p class="card-text">Browse our collection</p>
                    <a href="<?= Url::to(['book/index']) ?>" class="btn btn-outline-primary">View Books</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">✍️ Authors</h5>
                    <p class="card-text">Discover great writers</p>
                    <a href="<?= Url::to(['author/index']) ?>" class="btn btn-outline-primary">View Authors</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">⭐ Top Rated</h5>
                    <p class="card-text">Best books rated</p>
                    <a href="<?= Url::to(['book/index', 'sort' => '-rating']) ?>" class="btn btn-outline-primary">View All</a>
                </div>
            </div>
        </div>
    </div>

    <h2 class="mb-3">📚 Recent Books</h2>
    <?php if (empty($recentBooks)): ?>
        <div class="alert alert-info">
            No books in the catalog yet. <a href="<?= Url::to(['/room/book/create']) ?>">Add the first book</a>.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($recentBooks as $book): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100">
                        <?php if ($book->cover_image): ?>
                            <img src="<?= Html::encode($book->cover_image) ?>" class="card-img-top" alt="<?= Html::encode($book->title) ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white" style="height: 200px;">
                                <i class="bi bi-book" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= Html::encode($book->title) ?></h5>
                            <p class="card-text text-muted">
                                <?php foreach ($book->authors as $author): ?>
                                    <span class="badge bg-secondary"><?= Html::encode($author->name) ?></span>
                                <?php endforeach; ?>
                            </p>
                            <?php if ($book->year): ?>
                                <p class="card-text"><small class="text-muted"><?= $book->year ?></small></p>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="<?= Url::to(['/book/view', 'id' => $book->id]) ?>" class="btn btn-sm btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($topAuthors)): ?>
        <h2 class="mb-3 mt-5">⭐ Top Authors</h2>
        <div class="row">
            <?php foreach ($topAuthors as $author): ?>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= Html::encode($author->name) ?></h5>
                            <p class="card-text">
                                <small class="text-muted">
                                    <?= $author->getBooksCount() ?> books
                                </small>
                            </p>
                            <a href="<?= Url::to(['/author/view', 'id' => $author->id]) ?>" class="btn btn-sm btn-outline-primary">View Profile</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
