<?php
$path = substr($_SERVER["REQUEST_URI"], 7);
$depotId = str_replace("/key", "", $path);
if ($depotId == $path || strlen($depotId) < 3 || (string)(int)$depotId != $depotId)
{
	http_response_code(400);
	header("Cache-Control: public, max-age=2630000");
	exit;
}

$json = json_decode(file_get_contents("../depotkeys.json"), true);
if (array_key_exists($depotId, $json))
{
	http_response_code(200);
	header("Content-Type: text/plain;charset=utf-8");
	header("Cache-Control: public, max-age=2630000");
	echo $json[$depotId];
}
else
{
	http_response_code(400);
	header("Cache-Control: public, max-age=2630000");
	echo "Don't know a depot key for this depotId, sorry.";
}
