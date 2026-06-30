<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Plan */

$this->title = 'Plan ' . $model->pla_vcanio;
$this->params['breadcrumbs'][] = ['label' => 'Planes de Estudio', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="plan-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('admin')): ?>
            <?= Html::a('Actualizar', ['update', 'id' => $model->pla_id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Eliminar', ['delete', 'id' => $model->pla_id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => '¿Está seguro de que desea eliminar este plan de estudios?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <div class="card card-outline card-primary">
        <div class="card-body p-0">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'pla_id',
                    [
                        'attribute' => 'esc_id',
                        'value' => function($model) {
                            return $model->escuela ? $model->escuela->esc_vcnombre : null;
                        }
                    ],
                    'pla_vcanio',
                    'pla_icreditos',
                ],
            ]) ?>
        </div>
    </div>

</div>
