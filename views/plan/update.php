<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Plan */

$this->title = 'Actualizar Plan: ' . $model->pla_vcanio;
$this->params['breadcrumbs'][] = ['label' => 'Planes de Estudio', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->pla_vcanio, 'url' => ['view', 'id' => $model->pla_id]];
$this->params['breadcrumbs'][] = 'Actualizar';
?>
<div class="plan-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card card-primary">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
