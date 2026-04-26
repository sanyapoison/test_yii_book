<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\jui\DatePicker;

/** @var yii\web\View $this */
/** @var int $year */
/** @var array $authors */

$this->title = 'Top-10 authors by year';
$this->params['breadcrumbs'][] = $this->title;
?>

<h1>Top-10 authors for <?= Html::encode($year) ?></h1>

<?php $form = ActiveForm::begin([
    'method' => 'get',
    'action' => ['report/top-authors'],
]); ?>

<?= Html::dropDownList('year', $year, array_combine(
    range(date('Y'), 2000),
    range(date('Y'), 2000)
), ['class' => 'form-control', 'onchange' => 'this.form.submit()']) ?>



<div class="form-group" style="margin-top:10px;">
    <?= Html::submitButton('Show report', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>

<table class="table table-striped table-bordered">
    <tr><th>Author</th><th>Books count</th></tr>
    <?php foreach ($authors as $author): ?>
        <tr>
            <td><?= Html::encode($author->full_name) ?></td>
            <td><?= Html::encode($author->books_count) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
