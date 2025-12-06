<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Modul $model */

$this->title = 'Create Modul';
$this->params['breadcrumbs'][] = ['label' => 'Moduls', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="modul-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
