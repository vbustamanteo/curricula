<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true])->label('Nombre de usuario') ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true])->label('Correo Electrónico') ?>

    <?= $form->field($model, 'password')->passwordInput(['maxlength' => true])->label('Contraseña' . ($model->isNewRecord ? '' : ' (Dejar en blanco si no desea cambiarla)')) ?>

    <?= $form->field($model, 'status')->dropDownList([
        10 => 'Activo',
        0 => 'Inactivo',
    ])->label('Estado') ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
