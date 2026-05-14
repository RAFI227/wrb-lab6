<?php
namespace App;
use App\ClientFactory;

class ElasticExample {
    private $client;

    public function __construct() {
        $this->client = ClientFactory::make('http://elasticsearch:9200/');
    }

    public function indexDocument($index, $id, $data) {
        $r = $this->client->put("$index/_doc/$id", ['json' => $data]);
        return json_decode($r->getBody(), true);
    }

    public function search($index, $query) {
        $r = $this->client->get("$index/_search", [
            'json' => ['query' => ['match' => ['title' => $query]]]
        ]);
        return json_decode($r->getBody(), true);
    }

    public function deleteIndex($index) {
        try { $this->client->delete($index); } catch (\Exception $e) {}
    }
}
