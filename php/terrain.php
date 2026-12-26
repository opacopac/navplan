<?php
require_once "terrainHelper.php";

$positions = [];

switch($_SERVER['REQUEST_METHOD'])
{
    case 'GET':
        if (!$_GET["lon"] || !$_GET["lat"])
            die("ERROR: parameters missing!");
        $positions[] = [ floatval($_GET["lon"]), floatval($_GET["lat"]) ];
        if ($_GET["lon2"] && $_GET["lat2"])
            $positions[] = [ floatval($_GET["lon2"]), floatval($_GET["lat2"]) ];
        break;

    case 'POST':
        $postData = json_decode(file_get_contents('php://input'), true);
        if (!$postData || !$postData["positions"] || count($postData["positions"]) == 0)
            die("ERROR: parameters missing!");
        $positions = sanitizePositions($postData["positions"]);
        break;

    default :
        die("ERROR: invalid request method");
}


$terainHelper = new TerrainHelper();
$terrainInfo = $terainHelper->getTerrainInfo($positions);

echo json_encode(array("terrain" => $terrainInfo), JSON_NUMERIC_CHECK);


function sanitizePositions($rawPositions): array
{
    if (!is_array($rawPositions))
        die("ERROR: invalid positions");

    $positions = [];
    foreach ($rawPositions as $pos) {
        if (!is_array($pos) || count($pos) != 2 || !isset($pos[0], $pos[1]) || !is_numeric($pos[0]) || !is_numeric($pos[1]))
            die("ERROR: invalid positions");

        $lon = (float) $pos[0];
        $lat = (float) $pos[1];
        if (!is_finite($lon) || !is_finite($lat) || $lon < -180 || $lon > 180 || $lat < -90 || $lat > 90)
            die("ERROR: invalid positions");

        $positions[] = [$lon, $lat];
    }

    return $positions;
}
