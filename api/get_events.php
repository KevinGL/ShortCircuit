<?php

require_once __DIR__ . "/../db/pdo.php";

function getEvents(int $page = 1): array
{
    $pdo = getPDO();
    $stmt = $pdo->query("SELECT e.id, e.type, e.infos, e.date, s.name as society FROM event e JOIN society s ON e.society_id = s.id ORDER BY e.date");

    $events = $stmt->fetchAll();

    $eventsByCompany = [];
    foreach($events as $e)
    {
        $key = $e["society"];

        if(!isset($eventsByCompany[$key]))
        {
            $eventsByCompany[$key] = [];
        }

        $event = ["id" => $e["id"], "type" => $e["type"], "infos" => $e["infos"], "date" => $e["date"], "relaunch" => false];
    
        array_push($eventsByCompany[$key], $event);
    }

    foreach($eventsByCompany as $key => $value)
    {
        for($i = 0 ; $i < count($value) ; $i++)
        {
            if(str_contains($value[$i]["type"], "Candidature ") && count($value) === 1)
            {
                $ts = strtotime($value[$i]["date"]);
                if(time() - $ts > 10 * 24 * 3600)
                {
                    $eventsByCompany[$key][$i]["relaunch"] = true;
                }
            }
        }
    }

    $eventsPaginated = [];

    $nbByPage = 10;
    $offset = ($page - 1) * $nbByPage;

    $counter = 0;
    foreach($eventsByCompany as $key => $value)
    {
        if($counter >= $offset && $counter < $offset + $nbByPage)
        {
            $eventsPaginated[$key] = $value;
        }
    
        $counter++;
    }

    return $eventsPaginated;
}

function getNbPages(): int
{
    $pdo = getPDO();
    $stmt = $pdo->query("SELECT e.id, e.type, e.infos, e.date, s.name as society FROM event e JOIN society s ON e.society_id = s.id ORDER BY e.date");

    $events = $stmt->fetchAll();

    $eventsByCompany = [];
    foreach($events as $e)
    {
        $key = $e["society"];

        if(!isset($eventsByCompany[$key]))
        {
            $eventsByCompany[$key] = [];
        }

        $event = ["id" => $e["id"], "type" => $e["type"], "infos" => $e["infos"], "date" => $e["date"], "relaunch" => false];
    
        array_push($eventsByCompany[$key], $event);
    }

    return floor(count($eventsByCompany) / 10) + 1;
}

function getEventFromId(string $id)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM event WHERE id = :id");
    $stmt->execute(["id" => $id]);

    return $stmt->fetch();
}