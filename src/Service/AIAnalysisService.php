<?php
namespace App\Service;

use Symfony\Component\HttpClient\HttpClient;

class AIAnalysisService
{
    private $httpClient;
    private $pythonServiceUrl;

    public function __construct(string $pythonServiceUrl)
    {
        $this->httpClient = HttpClient::create();
        $this->pythonServiceUrl = $pythonServiceUrl; // e.g., Azure Function URL
    }

    public function analyzeRoom(string $photoUrl, array $dimensions): array
    {
        $response = $this->httpClient->request('POST', $this->pythonServiceUrl . '/analyze', [
            'json' => [
                'photoUrl' => $photoUrl,
                'dimensions' => $dimensions,
            ],
        ]);

        return $response->toArray();
    }
}
