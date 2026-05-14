<?php
namespace App;
use GuzzleHttp\Client;
 
class ClientFactory {
    public static function make(string $baseUrl): Client {
        return new Client(['base_uri' => $baseUrl, 'timeout' => 5.0]);
    }
}

