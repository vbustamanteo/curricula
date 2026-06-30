<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Facultad */

$this->title = 'Actualizar Facultad: ' . $model->fac_vcnombre;
$this->params['breadcrumbs'][] = ['label' => 'Facultades', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->fac_vcnombre, 'url' => ['view', 'id' => $model->fac_id]];
$this->params['breadcrumbs'][] = 'Actualizar';
?>
<div class="facultad-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card card-primary">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
