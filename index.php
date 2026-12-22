<?php 
require_once 'database.php';
$formateurs = $pdo->query('SELECT count* FROM formateurs')->fetchColumn();
?>
<div class="kpi-value"><?= $formateurs ?>
</div>