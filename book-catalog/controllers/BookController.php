<?php

namespace app\controllers;

use app\models\Book;
use app\models\Author;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class BookController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['user'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Book::find(),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }
    public function actionCreate()
    {
        $model = new Book();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                $selectedAuthorIds = $model->author_ids;
                if (is_array($selectedAuthorIds)) {
                    foreach ($selectedAuthorIds as $authorId) {
                        $bookAuthor = new \app\models\BookAuthor(); 
                        $bookAuthor->book_id = $model->id;
                        $bookAuthor->author_id = (int)$authorId;
                        $bookAuthor->save();
                    }
                }
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $authorsList = Author::find()->select(['full_name', 'id'])->indexBy('id')->column();
        return $this->render('create', [
            'model' => $model,
            'authorsList' => $authorsList,
        ]);
    }
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {

            if ($model->save()) {

                \app\models\BookAuthor::deleteAll(['book_id' => $model->id]);

                $selectedAuthorIds = $model->author_ids;

                if (is_array($selectedAuthorIds)) {
                    foreach ($selectedAuthorIds as $authorId) {
                        $bookAuthor = new \app\models\BookAuthor();
                        $bookAuthor->book_id = $model->id;
                        $bookAuthor->author_id = (int)$authorId;
                        $bookAuthor->save();
                    }
                }
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $authorsList = Author::find()->select(['full_name', 'id'])->indexBy('id')->column();
        $currentAuthorIds = $model->getAuthors()->select('id')->column();

        return $this->render('update', [
            'model' => $model,
            'currentAuthorIds' => $currentAuthorIds,
        ]);
    }
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрашиваемая страница не существует.');
    }
}