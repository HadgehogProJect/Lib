<?php

namespace app\controllers;

use app\models\Author;
use app\models\Subscription;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\StaleObjectException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class AuthorController extends Controller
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
                    [
                        'allow' => true,
                        'actions' => ['subscribe'],
                        'roles' => ['?'], 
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
            'query' => Author::find(),
            'pagination' => [
                'pageSize' => 20, 
            ],
            'sort' => [
                'defaultOrder' => [
                    'full_name' => SORT_ASC, 
                ]
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $booksDataProvider = new ActiveDataProvider([
            'query' => $model->getBooks(), 
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'year' => SORT_DESC, 
                    'title' => SORT_ASC,
                ]
            ],
        ]);

        return $this->render('view', [
            'model' => $model,
            'booksDataProvider' => $booksDataProvider, 
        ]);
    }
    public function actionCreate()
    {
        $model = new Author();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        try {
            $model->delete();
        } catch (StaleObjectException $e) {
            Yii::$app->session->setFlash('error', 'Не удалось удалить автора. Возможно, запись была изменена или удалена другим пользователем.');
            return $this->redirect(['index']);
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', 'Ошибка при удалении автора: ' . $e->getMessage());
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->redirect(['index']);
    }
    public function actionSubscribe($id)
    {


        $author = $this->findModel($id);

        $subscription = new Subscription();
        $subscription->author_id = $author->id;

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post('Subscription');
            $subscription->phone_number = $postData['phone_number'] ?? null;

            if ($subscription->validate() && $subscription->save()) {
                Yii::$app->session->setFlash('success', 'Вы успешно подписались на уведомления об авторе ' . $author->full_name . '.');
            } else {
                $errorMessages = [];
                foreach ($subscription->getFirstErrors() as $attribute => $error) {
                    $errorMessages[] = $error;
                }
                $errorMessageString = implode(' ', $errorMessages);
                Yii::$app->session->setFlash('error', 'Ошибка при подписке: ' . $errorMessageString);
            }
        }
        return $this->redirect(['view', 'id' => $author->id]);
    }
    protected function findModel($id)
    {
        if (($model = Author::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрашиваемая страница не существует.');
    }
}