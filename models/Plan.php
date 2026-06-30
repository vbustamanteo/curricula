<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "plan".
 *
 * @property int $pla_id
 * @property int $esc_id
 * @property string $pla_vcanio
 * @property int $pla_icreditos
 *
 * @property Escuela $escuela
 */
class Plan extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'plan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['esc_id', 'pla_vcanio', 'pla_icreditos'], 'required'],
            [['esc_id', 'pla_icreditos'], 'integer'],
            [['pla_vcanio'], 'string', 'max' => 4],
            [['esc_id'], 'exist', 'skipOnError' => true, 'targetClass' => Escuela::class, 'targetAttribute' => ['esc_id' => 'esc_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'pla_id' => 'ID',
            'esc_id' => 'Escuela Profesional',
            'pla_vcanio' => 'Año del Plan',
            'pla_icreditos' => 'Total de Créditos',
        ];
    }

    /**
     * Gets query for [[Escuela]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEscuela()
    {
        return $this->hasOne(Escuela::class, ['esc_id' => 'esc_id']);
    }
}
