<?php
require_once __DIR__ . '/vendor/autoload.php';

use GeminiAPI\Client;
use GeminiAPI\Resources\Parts\TextPart;

$data = json_decode(file_get_contents("php://input"));

$text = $data->text;

$client = new Client("AIzaSyBupmXuFmELMqNbd3yWqgPdZel75kdljgw");

$response = $client->geminiPro()->generateContent(
    new TextPart($text)
);

echo $response->text();