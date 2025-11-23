<?php

namespace app\controllers;

use app\models\Author;
use Yii;
use yii\web\Controller;

class ReportController extends Controller
{
    public function actionTopAuthors()
    {
        $year = Yii::$app->request->get('year', date('Y'));
        $topAuthors = Author::find()
            ->select(['author.id', 'author.full_name', 'COUNT(book.id) as book_count'])
            ->joinWith('books book')
            ->where(['book.year' => $year])
            ->groupBy('author.id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10)
            ->asArray()
            ->all();

        return $this->render('top-authors', [
            'topAuthors' => $topAuthors,
            'year' => $year,
        ]);
    }
}