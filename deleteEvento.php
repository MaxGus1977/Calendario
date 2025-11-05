<?php
require_once('config.php');
$id    		= $_REQUEST['id']; 

$sqlDeleteEvento = ("DELETE FROM eventoscalendar WHERE id = :id");
$stmt = $con->prepare($sqlDeleteEvento);
$stmt->execute([':id' => $id]);

?>
  