<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Facultad;

/**
 * FacultadSearch represents the model behind the search form of `app\models\Facultad`.
 */
class FacultadSearch extends Facultad
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fac_id'], 'integer'],
            [['fac_vccodigo', 'fac_vcnombre'], 'safe'],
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
        $query = Facultad::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'fac_id' => $this->fac_id,
        ]);

        $query->andFilterWhere(['like', 'fac_vccodigo', $this->fac_vccodigo])
            ->andFilterWhere(['like', 'fac_vcnombre', $this->fac_vcnombre]);

        return $dataProvider;
    }
}
