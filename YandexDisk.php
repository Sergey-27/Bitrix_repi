<?php


require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';

use GuzzleHttp\Client;

class YandexDiskService
{
    protected Client $client;
    protected string $token;

    public function __construct()
    {
        // Получаем токен из конфига
        $config = require __DIR__ . '/config.php';
        $this->token = $config['token'] ?? ''; // Защита от null

        $this->client = new Client([
            'base_uri' => 'https://cloud-api.yandex.net/v1/disk/',
            'headers' => [
                'Authorization' => 'OAuth ' . $this->token,
                'Content-Type' => 'application/json',
                'Accept-Language' => 'ru-RU'
            ],
        ]);
    }

    //  Загрузка файла (CREATE)
    public function uploadFile(string $localPath, string $diskPath): bool
    {
        $response = $this->client->get('resources/upload', [
            'query' => ['path' => $diskPath, 'overwrite' => true]
        ]);

        $uploadUrl = json_decode($response->getBody(), true)['href'];
        $fileStream = fopen($localPath, 'rb');

        $result = $this->client->put($uploadUrl, ['body' => $fileStream]);
   

        return $result->getStatusCode() === 201;
    }

    //  Удаление файла (DELETE)
    public function deleteFile(string $diskPath): bool
    {
        $response = $this->client->delete('resources', [
            'query' => ['path' => $diskPath]
        ]);

        return $response->getStatusCode() === 204;
    }

    //  Получение списка файлов (READ)
    public function getFiles(): array
    {
        $response = $this->client->get('resources', [
            'query' => ['path' => '/', 'limit' => 100]
        ]);

        $data = json_decode($response->getBody(), true);

        if (
            isset($data['_embedded']) &&
            isset($data['_embedded']['items']) &&
            is_array($data['_embedded']['items'])
        ) {
            $items = [];
            foreach ($data['_embedded']['items'] as $item) {
              
                $path = '/' . $item['name'];
                $items[] = [
                    'name' => $item['name'],
                    'path' => $path,
                    'type' => $item['type'],
                    'size' => $item['size'] ?? 0
                ];
            }
            return ['items' => $items];
        }

        // Если API вернуло ошибку или пустой список
        return ['items' => []];
    }
}