<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "facultad".
 *
 * @property int $fac_id
 * @property string $fac_vccodigo
 * @property string $fac_vcnombre
 *
 * @property Escuela[] $escuelas
 */
class Facultad extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'facultad';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fac_vccodigo', 'fac_vcnombre'], 'required'],
            [['fac_vccodigo'], 'string', 'max' => 2],
            [['fac_vcnombre'], 'string', 'max' => 64],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'fac_id' => 'ID',
            'fac_vccodigo' => 'Código',
            'fac_vcnombre' => 'Nombre de Facultad',
        ];
    }

    /**
     * Gets query for [[Escuelas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEscuelas()
    {
        return $this->hasMany(Escuela::class, ['fac_id' => 'fac_id']);
    }
}
