<?php

use common\models\Jadwal;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Jadwal';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Jadwal', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'kode',
            'hari',
            [
                'attribute' => 'kodeKelas.nama',
                'label' => 'Nama Kelas',
                'format' => 'raw',
                'value'  => function ($model) {
                    return Html::a(Html::encode($model->kodeKelas->nama), ['kelas/view', 'kode' => $model->kodeKelas->kode]);
                },
            ],

            [
                'attribute' => 'kodeKelas.ruang',
                'label' => 'Ruang Kelas',
            ],
            [
                'attribute' => 'kodeKelas.jam',
                'label' => 'Jam',
            ],
            [
                'attribute' => 'kodeKelas.n.nama',
                'label' => 'Dosen',
                'format' => 'raw',
                'value'  => function ($model) {
                    return Html::a(Html::encode($model->kodeKelas->n->nama), ['dosen/view', 'nid' => $model->kodeKelas->n->nid]);
                },
            ],
            [
                'attribute' => 'kodeKelas.kodeMk.nama',
                'label' => 'Nama MK',
                'format' => 'raw',
                'value'  => function ($model) {
                    return Html::a(Html::encode($model->kodeKelas->kodeMk->nama), ['mata-kuliah/view', 'kode' => $model->kodeKelas->kodeMk->kode]);
                },
            ],
            
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Jadwal $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'kode' => $model->kode]);
                },
            ],
        ],
    ]); ?>


</div>
