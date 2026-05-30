<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Author;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * AuthorController implements public actions for Author model.
 */
class AuthorController extends Controller
{
    /**
     * Lists all Author models.
     */
    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Author::find()->orderByName(),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Author model with their books.
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);

        $dataProvider = new ActiveDataProvider([
            'query' => $model->getBooks(),
            'pagination' => [
                'pageSize' => 12,
            ],
        ]);

        return $this->render('view', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Top 10 authors by books count.
     */
    public function actionTop(): string
    {
        $authors = Author::find()
            ->orderByBooksCount()
            ->limit(10)
            ->all();

        return $this->render('top', [
            'authors' => $authors,
        ]);
    }

    /**
     * Finds the Author model based on its primary key value.
     */
    protected function findModel(int $id): Author
    {
        if (($model = Author::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
