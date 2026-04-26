<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Author;

class ReportController extends Controller
{
    public function actionTopAuthors($year = null)
    {
        if ($year === null || !is_numeric($year)) {
            $year = date('Y');
        }

        $authors = Author::find()
            ->select(['author.*', 'COUNT(book.id) AS books_count'])
            ->joinWith('books')
            ->where(['book.year' => $year])
            ->groupBy('author.id')
            ->orderBy(['books_count' => SORT_DESC])
            ->limit(10)
            ->all();

        return $this->render('top-authors', [
            'authors' => $authors,
            'year' => $year,
        ]);
    }
}

