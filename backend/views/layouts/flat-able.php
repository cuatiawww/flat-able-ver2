<?php
use yii\helpers\Url;

// Set page specific variables
$page_title = $this->title ?? 'SISKOHATKES';
$active_menu = $this->params['active_menu'] ?? '';
$user_name = 'ADMIN USER';
$user_role = 'Administrator';

// Include custom header with correct paths for backend
include __DIR__ . '/_header.php';
?>

<?php include __DIR__ . '/../../../dist/includes/sidebar.php'; ?>

<?php include __DIR__ . '/../../../dist/includes/navbar.php'; ?>

<!-- [ Main Content ] start -->
<?= $content ?>
<!-- [ Main Content ] end -->

<?php include __DIR__ . '/_footer.php'; ?>
