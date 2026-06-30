<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "escuela".
 *
 * @property int $esc_id
 * @property string $esc_vccodigo
 * @property string $esc_vcnombre
 * @property int $fac_id
 *
 * @property Facultad $facultad
 * @property Plan[] $planes
 */
class Escuela extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'escuela';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['esc_vccodigo', 'esc_vcnombre', 'fac_id'], 'required'],
            [['fac_id'], 'integer'],
            [['esc_vccodigo'], 'string', 'max' => 1],
            [['esc_vcnombre'], 'string', 'max' => 64],
            [['fac_id'], 'exist', 'skipOnError' => true, 'targetClass' => Facultad::class, 'targetAttribute' => ['fac_id' => 'fac_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'esc_id' => 'ID',
            'esc_vccodigo' => 'Código',
            'esc_vcnombre' => 'Nombre de Escuela',
            'fac_id' => 'Facultad',
        ];
    }

    /**
     * Gets query for [[Facultad]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFacultad()
    {
        return $this->hasOne(Facultad::class, ['fac_id' => 'fac_id']);
    }

    /**
     * Gets query for [[Planes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlanes()
    {
        return $this->hasMany(Plan::class, ['esc_id' => 'esc_id']);
    }
}
