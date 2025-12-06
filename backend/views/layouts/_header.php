<!doctype html>
<html lang="en">
<head>
    <title><?php echo isset($page_title) ? $page_title : 'SISKOHATKES'; ?></title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- [Favicon] icon -->
    <link rel="icon" href="<?= Yii::getAlias('@web') ?>/../dist/assets/images/logo-kemenkes-sm.svg" type="image/x-icon" />

    <!-- [Google Font : Public Sans] -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- [Tabler Icons] -->
    <link rel="stylesheet" href="<?= Yii::getAlias('@web') ?>/../dist/assets/fonts/tabler-icons.min.css" />
    <!-- [Feather Icons] -->
    <link rel="stylesheet" href="<?= Yii::getAlias('@web') ?>/../dist/assets/fonts/feather.css" />
    <!-- [Font Awesome Icons] -->
    <link rel="stylesheet" href="<?= Yii::getAlias('@web') ?>/../dist/assets/fonts/fontawesome.css" />
    <!-- [Material Icons] -->
    <link rel="stylesheet" href="<?= Yii::getAlias('@web') ?>/../dist/assets/fonts/material.css" />
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="<?= Yii::getAlias('@web') ?>/../dist/assets/css/style.css" id="main-style-link" />
    <link rel="stylesheet" href="<?= Yii::getAlias('@web') ?>/../dist/assets/css/style-preset.css" />
</head>
<body data-pc-preset="preset-1" data-pc-sidebar-theme="dark" data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme="light">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="pc-loader">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
