<?php

require_once __DIR__ . "/../db/pdo.php";

function getNextEventsPossibles(string $event): array
{
    $next =
    [
        "Repérage" => ["Candidature offre d'emploi", "Candidature spontanée", "Expiration"],
        "Candidature offre d'emploi" => ["Relance", "Réponse négative", "Réponse positive", "Expiration"],
        "Candidature spontanée" => ["Relance", "Réponse négative", "Réponse positive", "Expiration"],
        "Relance" => ["Réponse négative", "Réponse positive", "Expiration"],
        "Réponse positive" => ["Entretien d'embauche", "Entretien téléphonique / visio", "Expiration"],
        "Entretien d'embauche" => ["Embauche", "Réponse négative", "Expiration"]
    ];

    if($event === "")
    {
        return ["Repérage", "Candidature offre d'emploi", "Candidature spontanée"];
    }

    return $next[$event] ?? [];
}

function isLastEvent(int $eventId, string $society): bool
{
    $pdo = getPDO();

    $stmt = $pdo->prepare("SELECT id FROM society WHERE name = :name");
    $stmt->execute(["name" => $society]);
    $res = $stmt->fetch();

    if(!$res)
    {
        return false;
    }

    $societyId = $res["id"];

    $stmt = $pdo->prepare("SELECT id FROM event WHERE society_id = :society_id ORDER BY id DESC LIMIT 1");
    $stmt->execute(["society_id" => $societyId]);
    $res = $stmt->fetch();

    if($res["id"] !== $eventId)
    {
        return false;
    }

    return true;
}