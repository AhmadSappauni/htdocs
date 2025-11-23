<?php

include_once '../Config/Database.php';
include_once '../Controllers/UserController.php';
include_once '../Views/index.php';

$userController->deleteMine($_GET['id']);
header('Location: ../Views/index.php?tabel=1');
exit;

?>