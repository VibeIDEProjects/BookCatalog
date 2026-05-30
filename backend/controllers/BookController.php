<?php

declare(strict_types=1);

namespace backend\controllers;

use backend\models\BookSearch;
use common\models\Book;
use common\models\BookAuthor;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * BookController implements the CRUD actions for Book model.
 */
class BookController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Book models with pagination.
     */
    public function actionIndex(): string
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Book model.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Book model.
     */
    public function actionCreate(): string|\yii\web\Response
    {
        $model = new Book();
        $selectedAuthors = [];

        if ($model->load(Yii::$app->request->post())) {
            $selectedAuthors = Yii::$app->request->post('authors', []);

            if ($model->save()) {
                $this->saveAuthors($model, $selectedAuthors);
                Yii::$app->session->setFlash('success', 'Book created successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'selectedAuthors' => $selectedAuthors,
        ]);
    }

    /**
     * Updates an existing Book model.
     */
    public function actionUpdate(int $id): string|\yii\web\Response
    {
        $model = $this->findModel($id);
        $selectedAuthors = $model->getAuthorIds();

        if ($model->load(Yii::$app->request->post())) {
            $selectedAuthors = Yii::$app->request->post('authors', []);

            if ($model->save()) {
                $this->saveAuthors($model, $selectedAuthors);
                Yii::$app->session->setFlash('success', 'Book updated successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'selectedAuthors' => $selectedAuthors,
        ]);
    }

    /**
     * Deletes an existing Book model.
     */
    public function actionDelete(int $id): \yii\web\Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Book deleted successfully.');
        return $this->redirect(['index']);
    }

    /**
     * Finds the Book model based on its primary key value.
     */
    protected function findModel(int $id): Book
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Save book-author relationships
     */
    protected function saveAuthors(Book $book, array $authorIds): void
    {
        BookAuthor::deleteAll(['book_id' => $book->id]);

        foreach ($authorIds as $authorId) {
            if ($authorId > 0) {
                $bookAuthor = new BookAuthor();
                $bookAuthor->book_id = $book->id;
                $bookAuthor->author_id = (int) $authorId;
                $bookAuthor->save();
            }
        }
    }
}
