<?php

namespace YandexSearchAPI;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

/**
 * Yandex Search API client for PHP
 * 
 * Официальная документация https://yandex.cloud/ru/docs/search-api/
 * 
 * @url https://github.com/NullDec0de/YandexSearchAPI-php
 * @author nulldec0de
 */
class YandexSearchAPIClient
{
    private const BASE_URL = "https://searchapi.api.cloud.yandex.net/v2/web/searchAsync";
    private const OPERATION_URL = "https://operation.api.cloud.yandex.net/operations/";
    private const IAM_TOKEN_URL = "https://iam.api.cloud.yandex.net/iam/v1/tokens";

    private ?IamTokenResponse $iamTokenData = null;
    private LoggerInterface $logger;
    private Client $httpClient;

    public function __construct(
        private readonly string $folderId,
        private readonly string $oauthToken,
        ?LoggerInterface $logger = null,
        ?Client $httpClient = null
    ) {
        $this->logger = $logger ?? new NullLogger();
        $this->httpClient = $httpClient ?? new Client(['timeout' => 30]);
        $this->iamTokenData = $this->getIamTokenFromOauth($oauthToken);
    }

    /**
     * Получение IAM токена (с автоматическим обновлением если просрочен)
     */
    private function getIamToken(): string
    {
        if ($this->iamTokenData === null || $this->iamTokenData->isExpired()) {
            $this->iamTokenData = $this->getIamTokenFromOauth($this->oauthToken);
            $this->logger->debug('IAM token is expired, renewed');
        }
        return $this->iamTokenData->iamToken;
    }

    /**
     * Преобразование OAuth токена в IAM токен
     * 
     * @param string $oauthToken OAuth токен
     * @throws YandexAuthError
     */
    private function getIamTokenFromOauth(string $oauthToken): IamTokenResponse
    {
        try {
            $response = $this->httpClient->post(self::IAM_TOKEN_URL, [
                'json' => ['yandexPassportOauthToken' => $oauthToken],
                'timeout' => 10
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return IamTokenResponse::fromArray($data);
        } catch (GuzzleException $e) {
            throw new YandexAuthError("Failed to get IAM token from OAuth: " . $e->getMessage());
        }
    }

    /**
     * Выполнение поискового запроса
     *
     * @param string $queryText Текст запроса
     * @param SearchType $searchType Тип поиска
     * @param Region $region Регион поиска
     * @param int $page Номер страницы
     * @param int $nLinks Количество ссылок на странице
     * @param float $responseTimeout Таймаут ответа
     * 
     * @throws YandexSearchAPIError
     */
    public function search(
        string $queryText,
        SearchType $searchType = SearchType::RUSSIAN,
        Region $region = Region::RUSSIA,
        int $page = 0,
        int $nLinks = 10,
        float $responseTimeout = 5.0
    ): string {
        $headers = [
            "Authorization" => "Bearer " . $this->getIamToken(),
            "Content-Type" => "application/json"
        ];

        $body = [
            "query" => [
                "searchType" => $searchType->value,
                "queryText" => $queryText,
                "page" => $page,
            ],
            "groupSpec" => [
                "groupsOnPage" => $nLinks,
            ],
            "region" => $region->value,
            "l10N" => "ru",
            "folderId" => $this->folderId,
            "responseFormat" => ResponseFormat::XML->value,
        ];

        try {
            $response = $this->httpClient->post(self::BASE_URL, [
                'headers' => $headers,
                'json' => $body,
                'timeout' => $responseTimeout
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data['id'];
        } catch (GuzzleException $e) {
            throw new YandexSearchAPIError("Search request failed: " . $e->getMessage());
        }
    }

    /**
     * Проверка статуса операции
     * 
     * @param string $operationId Идентификатор операции
     * @return array<string, mixed>
     * @throws YandexSearchAPIError
     */
     
    private function checkOperationStatus(string $operationId): array
    {
        $headers = [
            "Authorization" => "Bearer " . $this->getIamToken()
        ];

        try {
            $response = $this->httpClient->get(self::OPERATION_URL . $operationId, [
                'headers' => $headers,
                'timeout' => 30
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            throw new YandexSearchAPIError("Status check failed: " . $e->getMessage());
        }
    }

    /**
     * Получение результатов поиска при завершении операции
     * 
     * @param string $operationId Идентификатор операции
     * @return string
     * @throws YandexSearchAPIError
     *
     */
    public function getSearchResults(string $operationId): string
    {
        $status = $this->checkOperationStatus($operationId);

        if (!isset($status['done']) || !$status['done']) {
            throw new YandexSearchAPIError("No response data available");
        }

        if (!isset($status['response']['rawData'])) {
            throw new YandexSearchAPIError("No response data available");
        }

        try {
            return base64_decode($status['response']['rawData']);
        } catch (\Throwable $e) {
            throw new YandexSearchAPIError("Failed to decode results: " . $e->getMessage());
        }
    }

    /**
     * Извлечение ссылок из XML контента
     * 
     * @param string $xmlContent XML контент
     * @return string[]
     */
    public static function extractYandexSearchLinks(string $xmlContent): array
    {
        $urls = [];

        try {
            $xml = new \SimpleXMLElement($xmlContent);

            foreach ($xml->xpath('.//group') as $group) {
                $doc = $group->doc;
                if ($doc && isset($doc->url)) {
                    $url = (string) $doc->url;
                    if (!empty($url)) {
                        $urls[] = $url;
                    }
                }
            }
        } catch (\Exception $e) {
            error_log("Error parsing XML: " . $e->getMessage());
        }

        return $urls;
    }

    /**
     * Выполнение поиска и ожидание результатов
     * 
     * @param string $queryText Текст запроса
     * @param SearchType $searchType Тип поиска
     * @param Region $region Регион поиска
     * @param int $maxWait Максимальное время ожидания в секундах
     * @param int $interval Интервал ожидания в секундах
     * @param int $nLinks Количество ссылок на странице
     * @return string
     */
    public function searchAndWait(
        string $queryText,
        SearchType $searchType = SearchType::RUSSIAN,
        Region $region = Region::RUSSIA,
        int $maxWait = 300,
        int $interval = 1,
        int $nLinks = 10
    ): string {
        $operationId = $this->search($queryText, $searchType, $region, 0, $nLinks);
        $startTime = time();

        while ((time() - $startTime) < $maxWait) {
            try {
                $status = $this->checkOperationStatus($operationId);

                if (isset($status['done']) && $status['done']) {
                    return $this->getSearchResults($operationId);
                }

                sleep($interval);
            } catch (YandexSearchAPIError $e) {
                throw $e;
            }
        }

        throw new YandexSearchTimeoutError("Timeout waiting for search results after {$maxWait} seconds");
    }

    /**
     * Получение ссылок из результатов поиска
     * 
     * @param string $queryText Текст запроса
     * @param SearchType $searchType Тип поиска
     * @param Region $region Регион поиска
     * @param int $nLinks Количество ссылок на странице
     * @param int $maxWait Максимальное время ожидания в секундах
     * @param int $interval Интервал ожидания в секундах
     * @return string[]
     *
     */
    public function getLinks(
        string $queryText,
        SearchType $searchType = SearchType::RUSSIAN,
        Region $region = Region::RUSSIA,
        int $nLinks = 10,
        int $maxWait = 300,
        int $interval = 1
    ): array {
        $results = $this->searchAndWait($queryText, $searchType, $region, $maxWait, $interval, $nLinks);
        $links = self::extractYandexSearchLinks($results);

        if (count($links) !== $nLinks) {
            $this->logger->warning("Found " . count($links) . " links but expected {$nLinks} links.");
        }

        return $links;
    }
}
