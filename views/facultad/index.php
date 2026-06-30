<?php
use yii\helpers\Html;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\FacultadSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Facultades';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="facultad-index">

    <?php 
    $gridColumns = [
        ['class' => 'kartik\grid\SerialColumn'],
        'fac_id',
        'fac_vccodigo',
        'fac_vcnombre',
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
            'heading' => '<h3 class="panel-title"><i class="fas fa-building"></i> ' . Html::encode($this->title) . '</h3>',
            'type' => GridView::TYPE_PRIMARY,
            'before' => Yii::$app->user->can('admin') ? Html::a('<i class="fas fa-plus"></i> Crear Facultad', ['create'], ['class' => 'btn btn-success']) : '',
        ],
    ]);
    ?>
</div>
