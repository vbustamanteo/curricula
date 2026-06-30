<?php
use yii\helpers\Html;
use kartik\grid\GridView;
use app\models\Escuela;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\PlanSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Planes de Estudio';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="plan-index">

    <?php 
    $gridColumns = [
        ['class' => 'kartik\grid\SerialColumn'],
        'pla_id',
        [
            'attribute' => 'esc_id',
            'value' => 'escuela.esc_vcnombre',
            'filter' => ArrayHelper::map(Escuela::find()->asArray()->all(), 'esc_id', 'esc_vcnombre'),
            'filterInputOptions' => ['class' => 'form-control', 'prompt' => 'Todas'],
        ],
        'pla_vcanio',
        'pla_icreditos',
        [
            'class' => 'kartik\grid\ActionColumn',
            'template' => Yii::$app->user->can('admin') ? '{view} {update} {delete}' : '{view}',
        ],
    ];

    echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => $gridColumns,
        'responsive' => true,
        'hover' => true,
        'condensed' => true,
        'floatHeader' => false,
        'panel' => [
            'heading' => '<h3 class="panel-title"><i class="fas fa-book"></i> ' . Html::encode($this->title) . '</h3>',
            'type' => GridView::TYPE_PRIMARY,
            'before' => Yii::$app->user->can('admin') ? Html::a('<i class="fas fa-plus"></i> Crear Plan de Estudios', ['create'], ['class' => 'btn btn-success']) : '',
        ],
    ]);
    ?>
</div>
