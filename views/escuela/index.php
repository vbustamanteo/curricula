<?php
use yii\helpers\Html;
use kartik\grid\GridView;
use app\models\Facultad;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\EscuelaSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Escuelas Profesionales';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="escuela-index">

    <?php 
    $gridColumns = [
        ['class' => 'kartik\grid\SerialColumn'],
        'esc_id',
        'esc_vccodigo',
        'esc_vcnombre',
        [
            'attribute' => 'fac_id',
            'value' => 'facultad.fac_vcnombre',
            'filter' => ArrayHelper::map(Facultad::find()->asArray()->all(), 'fac_id', 'fac_vcnombre'),
            'filterInputOptions' => ['class' => 'form-control', 'prompt' => 'Todas'],
        ],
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
            'heading' => '<h3 class="panel-title"><i class="fas fa-graduation-cap"></i> ' . Html::encode($this->title) . '</h3>',
            'type' => GridView::TYPE_PRIMARY,
            'before' => Yii::$app->user->can('admin') ? Html::a('<i class="fas fa-plus"></i> Crear Escuela Profesional', ['create'], ['class' => 'btn btn-success']) : '',
        ],
    ]);
    ?>
</div>
