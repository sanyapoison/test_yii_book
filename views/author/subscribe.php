<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Author $model */


$this->title = 'Subscribe Author: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->author_id, 'url' => ['view', 'id' => $model->author_id]];
$this->params['breadcrumbs'][] = 'Subscribe';

\yii\web\YiiAsset::register($this);
?>

<h1>Подписка на автора <?= Html::encode($author->full_name) ?></h1>

<?php $form = ActiveForm::begin(); ?>
<?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
<div class="form-group">
    <?= Html::submitButton('Подписаться', ['class' => 'btn btn-primary']) ?>
</div>
<?php ActiveForm::end(); ?>
