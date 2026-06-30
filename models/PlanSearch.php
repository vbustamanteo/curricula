<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Plan;

/**
 * PlanSearch represents the model behind the search form of `app\models\Plan`.
 */
class PlanSearch extends Plan
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pla_id', 'esc_id', 'pla_icreditos'], 'integer'],
            [['pla_vcanio'], 'safe'],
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
        $query = Plan::find();
        
        $query->joinWith(['escuela']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'pla_id' => $this->pla_id,
            'plan.esc_id' => $this->esc_id,
            'pla_icreditos' => $this->pla_icreditos,
        ]);

        $query->andFilterWhere(['like', 'pla_vcanio', $this->pla_vcanio]);

        return $dataProvider;
    }
}
