<?php

use common\models\Mahasiswa;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\dt\ActivedtProvider $dtProvider */

$this->title = 'Mahasiswa';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mahasiswa-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Mahasiswa', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
   
    <table class="table">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data as $dt): ?>
            <tr>
                <td><?= Html::encode($dt->nim) ?></td>
                <td><?= Html::encode($dt->nama) ?></td>
                <td><?= Html::encode($dt->programStudi->nama) ?></td>
                <td>
                    <?= Html::a(
                        Html::tag('i', '', ['class' => 'fa-solid fa-eye']),
                        ['view', 'nim' => $dt->nim],
                        ['title' => 'Lihat', 'dt-pjax' => '0']
                    ) ?>

                    <?= Html::a(
                        Html::tag('i', '', ['class' => 'fa-solid fa-pen']),
                        ['update', 'nim' => $dt->nim],
                        ['title' => 'Ubah', 'dt-pjax' => '0']
                    ) ?>

                    <?= Html::a(
                        Html::tag('i', '', ['class' => 'fa-solid fa-trash']),
                        ['delete', 'nim' => $dt->nim],
                        [
                            'title' => 'Hapus',
                            'dt-method' => 'post',
                            'dt-confirm' => 'Are you sure you want to delete this student?',
                            'dt-pjax' => '0',
                        ]
                    ) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


</div>
