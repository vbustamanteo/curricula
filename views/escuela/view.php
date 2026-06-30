<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Escuela */

$this->title = $model->esc_vcnombre;
$this->params['breadcrumbs'][] = ['label' => 'Escuelas Profesionales', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="escuela-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('admin')): ?>
            <?= Html::a('Actualizar', ['update', 'id' => $model->esc_id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Eliminar', ['delete', 'id' => $model->esc_id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => '¿Está seguro de que desea eliminar esta escuela profesional?',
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
                    'esc_id',
                    'esc_vccodigo',
                    'esc_vcnombre',
                    [
                        'attribute' => 'fac_id',
                        'value' => function($model) {
                            return $model->facultad ? $model->facultad->fac_vcnombre : null;
                        }
                    ],
                ],
            ]) ?>
        </div>
    </div>

</div>
