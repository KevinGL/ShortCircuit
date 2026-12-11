<?php

session_start();

if(!isset($_SESSION["auth"]))
{
    header("location: auth/login.php");
    die();
}

require_once __DIR__ . "/../db/pdo.php";

if(!isset($_GET["company"]))
{
    $_SESSION["flash"] = ["status" => "error", "message" => "Paramètre manquant"];
    header('location: ../home.php');
    die();
}

$pdo = getPDO();

$stmt = $pdo->prepare("SELECT id FROM society WHERE name = :name");
$stmt->execute(["name" => $_GET["company"]]);
$res = $stmt->fetch();

if(!$res)
{
    $_SESSION["flash"] = ["status" => "error", "message" => "Une erreur s'est produite"];
    header('location: ../home.php');
    die();
}

$id = $res["id"];

$stmt = $pdo->prepare("DELETE FROM society WHERE id = :id");
$stmt->execute(["id" => $id]);

$stmt = $pdo->prepare("DELETE FROM event WHERE society_id = :id");
$stmt->execute(["id" => $id]);

$_SESSION["flash"] = ["status" => "error", "message" => "Chronologie supprimée"];
header('location: ../home.php?page=' . $_SESSION["prev_page"]);