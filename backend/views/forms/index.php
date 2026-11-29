<?php

use common\models\Forms;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Forms';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="forms-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Forms', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'kodeKelas.nama',
                'label' => 'Nama Kelas',
                'format' => 'raw',
                'value'  => function ($model) {
                    return Html::a(Html::encode($model->kodeKelas->nama), ['kelas/view', 'kode' => $model->kodeKelas->kode]);
                },
            ],

            [
                'attribute' => 'nim0.nama',
                'label' => 'Nama Mahasiswa',
                'format' => 'raw',
                'value'  => function ($model) {
                    return Html::a(Html::encode($model->nim0->nama), ['mahasiswa/view', 'nim' => $model->nim0->nim]);
                },
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Forms $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'kode_kelas' => $model->kode_kelas, 'nim' => $model->nim]);
                 }
            ],
        ],
    ]); ?>


</div>
