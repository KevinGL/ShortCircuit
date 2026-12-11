<?php

session_start();

if(!isset($_SESSION["auth"]))
{
    header("location: auth/login.php");
    die();
}

require_once __DIR__ . "/../db/pdo.php";
require_once __DIR__ . "/../utils/event.php";

if(!isset($_GET["id"]) || $_GET["id"] === "")
{
    $_SESSION["flash"] = ["status" => "error", "message" => "Une erreur s'est produite"];
    header("location: " . $_SERVER['HTTP_REFERER'] ?? "../home.php");
    die();
}

if(!isset($_GET["society"]) || $_GET["society"] === "")
{
    $_SESSION["flash"] = ["status" => "error", "message" => "Une erreur s'est produite"];
    header("location: " . $_SERVER['HTTP_REFERER'] ?? "../home.php");
    die();
}

$lastEvent = isLastEvent($_GET["id"], $_GET["society"]);

if(!$lastEvent)
{
    $_SESSION["flash"] = ["status" => "error", "message" => "Vous ne pouvez que supprimer le dernier événement de la chronologie"];
    header("location: ../home.php");
    die();
}

$pdo = getPDO();
$stmt = $pdo->prepare("DELETE FROM event WHERE id = :id");
$stmt->execute(["id" => $_GET["id"]]);

$_SESSION["flash"] = ["status" => "success", "message" => "Evénement supprimé"];
header("location: ../home.php?page=" . $_SESSION["prev_page"]);