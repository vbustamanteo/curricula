<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Escuela */

$this->title = 'Crear Escuela Profesional';
$this->params['breadcrumbs'][] = ['label' => 'Escuelas Profesionales', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="escuela-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card card-primary">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
