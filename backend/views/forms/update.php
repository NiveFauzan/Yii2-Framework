<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Forms $model */

$this->title = 'Update Forms: ' . $model->kode_kelas;
$this->params['breadcrumbs'][] = ['label' => 'Forms', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->kode_kelas, 'url' => ['view', 'kode_kelas' => $model->kode_kelas, 'nim' => $model->nim]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="forms-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
