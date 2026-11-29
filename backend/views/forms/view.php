<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Forms $model */

$this->title = $model->kode_kelas;
$this->params['breadcrumbs'][] = ['label' => 'Forms', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="forms-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'kode_kelas' => $model->kode_kelas, 'nim' => $model->nim], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'kode_kelas' => $model->kode_kelas, 'nim' => $model->nim], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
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
        ],
    ]) ?>

</div>
