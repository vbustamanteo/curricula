<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Facultad;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Escuela */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="escuela-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php
        $facultades = ArrayHelper::map(Facultad::find()->all(), 'fac_id', 'fac_vcnombre');
        echo $form->field($model, 'fac_id')->dropDownList($facultades, ['prompt' => 'Seleccione una Facultad']);
    ?>

    <?= $form->field($model, 'esc_vccodigo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'esc_vcnombre')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
