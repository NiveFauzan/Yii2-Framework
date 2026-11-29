<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Kelas $model */

$this->title = $model->kode;
$this->params['breadcrumbs'][] = ['label' => 'Kelas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="kelas-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'kode' => $model->kode], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'kode' => $model->kode], [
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
            
        ],
    ]) ?>

</div>
