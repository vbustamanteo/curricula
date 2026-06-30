<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Escuela;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Plan */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="plan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php
        $escuelas = ArrayHelper::map(Escuela::find()->all(), 'esc_id', 'esc_vcnombre');
        echo $form->field($model, 'esc_id')->dropDownList($escuelas, ['prompt' => 'Seleccione una Escuela Profesional']);
    ?>

    <?= $form->field($model, 'pla_vcanio')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'pla_icreditos')->textInput(['type' => 'number']) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
