<?php
require_once __DIR__."/../config/database.php";
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (empty($_POST["username"]) || empty($_POST["password"])) {
        $error = "Les champs doivent être remplis";
    } else {
        $username = $_POST["username"];
        $password = hash("sha256", $_POST["password"]); 

        $sql = "SELECT * FROM user WHERE username=? AND password=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch();
        error_log(print_r($user, true));

        if (!$user) {
            $error = "Veuillez vérifier vos credentials";
        } else {
            $_SESSION["id_user"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];
            header("Location: /index.php");
            exit();
        }
    }
}
require __DIR__ ."/../view/login.php";
?>