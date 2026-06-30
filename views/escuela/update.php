<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Escuela */

$this->title = 'Actualizar Escuela: ' . $model->esc_vcnombre;
$this->params['breadcrumbs'][] = ['label' => 'Escuelas Profesionales', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->esc_vcnombre, 'url' => ['view', 'id' => $model->esc_id]];
$this->params['breadcrumbs'][] = 'Actualizar';
?>
<div class="escuela-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card card-primary">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
