<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Escuela;

/**
 * EscuelaSearch represents the model behind the search form of `app\models\Escuela`.
 */
class EscuelaSearch extends Escuela
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['esc_id', 'fac_id'], 'integer'],
            [['esc_vccodigo', 'esc_vcnombre'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Escuela::find();
        
        // Cargar relación para poder ordenar/filtrar si fuera necesario
        $query->joinWith(['facultad']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'esc_id' => $this->esc_id,
            'escuela.fac_id' => $this->fac_id,
        ]);

        $query->andFilterWhere(['like', 'esc_vccodigo', $this->esc_vccodigo])
            ->andFilterWhere(['like', 'esc_vcnombre', $this->esc_vcnombre]);

        return $dataProvider;
    }
}
