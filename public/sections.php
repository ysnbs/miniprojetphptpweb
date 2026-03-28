<?php
require_once __DIR__ ."/../config/database.php";
session_start();
if (!isset($_SESSION["id_user"])){
    header("location: /login.php");
    exit();
}
$stmt=$pdo->prepare("select * from section ");
$stmt->execute();
$sections=$stmt->fetchAll();
require_once __DIR__ ."/../view/sections.php";