<?php 
require_once __DIR__."/../config/database.php";
session_start();
$edit=0;
if (!isset($_SESSION["id_user"])){
    header("location: /login.php");
    exit();
}

$sql= "select * from section ";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$sections=$stmt->fetchAll();
if($_SERVER["REQUEST_METHOD"]=== "POST" && isset( $_POST["edit"] )){
    $nom= $_POST["nom"];
    $id= $_POST["id"];
    $date_naissance= $_POST["date_naissance"];
    $section_id= $_POST["section_id"];
    $edit=1;
}
if($_SERVER["REQUEST_METHOD"]=== "POST" && isset( $_POST["edited"] )){
    $id= $_POST["id"];
    $nom_edited=$_POST["nom"];
    $date_naissance_edited= $_POST["date_naissance"];
    $section_id_edited= $_POST["section_id"];
    $edit=0;
    $sql="update etudiant set nom=? , date_naissance=? ,section_id=?   WHERE id = ?";
    $params=[$nom_edited,$date_naissance_edited,$section_id_edited,$id];
    $stmt=$pdo->prepare($sql);
    $stmt->execute($params);
}
if($_SERVER["REQUEST_METHOD"]=== "POST" && isset( $_POST["delete"] )){
    $id=$_POST["id"];
    $stmt=$pdo->prepare("delete from etudiant where id = ?")->execute([$id]);
}
if($_SERVER["REQUEST_METHOD"]=== "POST" && isset( $_POST["add"] )){
    $nom= $_POST["nom"];
    $date_naissance= $_POST["date_naissance"];
    $section_id= $_POST["section_id"];
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === 0) {

        $nomImage = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $_FILES["image"]["name"]);

        $tmpName = $_FILES["image"]["tmp_name"];
        move_uploaded_file($tmpName, "images/" . $nomImage);

        $sql = "INSERT INTO etudiant (nom, date_naissance, section_id, image) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $date_naissance, $section_id, $nomImage]);
    }  
}
$section= $_GET["section"] ?? "";
$sql="select * from etudiant";
$params=[];
if (!empty($section)){
    $sql.= " where section_id = ? ";
    $params[]=$section;
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$etudiants=$stmt->fetchAll();
require_once __DIR__."/../view/etudiants.php";
?>