<?php

use common\models\Kelas;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Kelas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kelas-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Kelas', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'kode',
            'nama',
            'ruang',
            'jam',
            [
                'attribute' => 'n.nama',
                'label' => 'Dosen',
                'format' => 'raw',
                'value'  => function ($model) {
                    return Html::a(Html::encode($model->n->nama), ['dosen/view', 'nid' => $model->nid]);
                },
            ],
            [
                'attribute' => 'kodeMk.nama',
                'label' => 'Mata Kuliah',
                'format' => 'raw',
                'value'  => function ($model) {
                    return Html::a(Html::encode($model->kodeMk->nama), ['mata-kuliah/view', 'kode' => $model->kodeMk->kode]);
                },
            ],

            [
                'label' => 'Mahasiswa',
                'format' => 'raw',
                'value' => function($model) {
                    $nama = [];
                    foreach($model->nims as $mahasiswa) {
                        $nama[] = Html::a(Html::encode($mahasiswa->nama), ['mahasiswa/view', 'nim' => $mahasiswa->nim]);
                    }
                    return implode('<br>', $nama);
                }
            ],
           

            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Kelas $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'kode' => $model->kode]);
                 }
            ],
        ],
    ]); ?>


</div>
