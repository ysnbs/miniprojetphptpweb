<?php
session_start();
if(!(isset($_SESSION["id_user"]))){
    header("location:/login.php");
    exit();
}
require_once __DIR__."/../view/index.php";