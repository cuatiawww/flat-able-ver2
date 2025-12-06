<?php

use app\models\Modul;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\ModulSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'KONFIGURASI NAVIGASI';
$page_title = 'KONFIGURASI NAVIGASI';
$page_description = 'Tatakelola Pengaturan Section Menu Sistem';
?>

<!-- [ Main Content ] start -->
<div class="pc-container">
    <div class="pc-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center justify-content-between">
                    <div class="col-sm-auto">
                        <div class="page-header-title">
                            <h5 class="mb-0 font-weight-600 fw-bold"><?= Html::encode($page_title) ?></h5>
                        </div>
                        <p><?= Html::encode($page_description) ?></p>
                    </div>
                    <div class="col-sm-auto">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= Url::to(['/site/index']) ?>"><i class="ph-duotone ph-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">Konfigurasi</a></li>
                            <li class="breadcrumb-item" aria-current="page">Navigasi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Daftar Navigasi</h5>
                            <?= Html::a('<i class="ti ti-plus"></i> Tambah Navigasi', ['create'], [
                                'class' => 'btn btn-success'
                            ]) ?>
                        </div>

                        <?php Pjax::begin(['id' => 'modul-grid']); ?>

                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'layout' => "{items}\n{pager}",
                            'tableOptions' => ['class' => 'table table-hover'],
                            'pager' => [
                                'class' => 'yii\bootstrap5\LinkPager',
                                'options' => ['class' => 'pagination justify-content-end'],
                            ],
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    'header' => 'NO',
                                    'headerOptions' => ['style' => 'width: 50px'],
                                ],
                                [
                                    'attribute' => 'label',
                                    'header' => 'NAMA NAVIGASI',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return Html::encode($model->label);
                                    }
                                ],
                                [
                                    'attribute' => 'deskripsi',
                                    'header' => 'KETERANGAN',
                                ],
                                [
                                    'attribute' => 'urutan',
                                    'header' => 'URUTAN',
                                    'headerOptions' => ['style' => 'width: 100px'],
                                    'contentOptions' => ['class' => 'text-center'],
                                ],
                                [
                                    'label' => 'JUMLAH MODUL',
                                    'format' => 'raw',
                                    'headerOptions' => ['style' => 'width: 150px'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'value' => function($model) {
                                        $count = $model->jumlahSubModul;
                                        return '<span class="badge bg-primary">' . $count . ' modul</span>';
                                    }
                                ],
                                [
                                    'attribute' => 'is_active',
                                    'header' => 'STATUS',
                                    'format' => 'raw',
                                    'headerOptions' => ['style' => 'width: 100px'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'value' => function($model) {
                                        return $model->is_active
                                            ? '<span class="badge bg-success">Aktif</span>'
                                            : '<span class="badge bg-danger">Nonaktif</span>';
                                    },
                                    'filter' => [1 => 'Aktif', 0 => 'Nonaktif'],
                                ],
                                [
                                    'class' => ActionColumn::className(),
                                    'header' => 'AKSI',
                                    'headerOptions' => ['style' => 'width: 120px'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'template' => '{update} {delete}',
                                    'buttons' => [
                                        'update' => function ($url, $model, $key) {
                                            return Html::a('<i class="ti ti-edit"></i>', $url, [
                                                'class' => 'btn btn-sm btn-warning',
                                                'title' => 'Edit',
                                            ]);
                                        },
                                        'delete' => function ($url, $model, $key) {
                                            return Html::a('<i class="ti ti-trash"></i>', $url, [
                                                'class' => 'btn btn-sm btn-danger',
                                                'title' => 'Hapus',
                                                'data' => [
                                                    'confirm' => 'Apakah Anda yakin ingin menghapus navigasi ini?',
                                                    'method' => 'post',
                                                ],
                                            ]);
                                        },
                                    ],
                                    'urlCreator' => function ($action, Modul $model, $key, $index, $column) {
                                        return Url::toRoute([$action, 'id' => $model->id]);
                                    }
                                ],
                            ],
                        ]); ?>

                        <?php Pjax::end(); ?>

                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->

    </div>
</div>
<!-- [ Main Content ] end -->
