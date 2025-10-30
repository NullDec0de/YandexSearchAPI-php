<?php
/**
 * Пример использования Yandex Search API PHP Client
 * 
 * Перед запуском убедитесь, что:
 * 1. Установлены все зависимости через composer install
 * 2. У вас есть OAuth токен от Yandex
 * 3. У вас есть Folder ID в Yandex Cloud
 */

require_once __DIR__ . '/vendor/autoload.php';

use YandexSearchAPI\YandexSearchAPIClient;
use YandexSearchAPI\SearchType;
use YandexSearchAPI\Region;
use YandexSearchAPI\YandexSearchAPIError;
use YandexSearchAPI\YandexSearchTimeoutError;
use YandexSearchAPI\YandexAuthError;

// Конфигурация
$folderId = 'your-folder-id'; // Замените на ваш Folder ID
$oauthToken = 'your-oauth-token'; // Замените на ваш OAuth токен

try {
    // Инициализация клиента
    $client = new YandexSearchAPIClient(
        folderId: $folderId,
        oauthToken: $oauthToken
    );

    echo "=== Пример 1: Простой поиск ссылок ===\n\n";
    
    // Получение ссылок из результатов поиска
    $links = $client->getLinks(
        queryText: 'Московские плюшки',
        searchType: SearchType::RUSSIAN,
        region: Region::MOSCOW_AND_MOSCOW_REGION,
        nLinks: 10
    );
    
    echo "Найдено ссылок: " . count($links) . "\n\n";
    foreach ($links as $index => $link) {
        echo ($index + 1) . ". $link\n";
    }

    echo "\n\n=== Пример 2: Асинхронный поиск ===\n\n";
    
    // Асинхронный поиск
    $operationId = $client->search(
        queryText: 'Yandex Cloud документация',
        searchType: SearchType::RUSSIAN,
        region: Region::RUSSIA,
        page: 0,
        nLinks: 5
    );
    
    echo "ID операции: $operationId\n";
    echo "Ожидание результатов...\n";
    
    // Небольшая задержка перед проверкой результатов
    sleep(2);
    
    // Получение результатов
    $xmlResults = $client->getSearchResults($operationId);
    echo "Получено результатов (XML длина): " . strlen($xmlResults) . " байт\n";
    
    // Извлечение ссылок
    $extractedLinks = YandexSearchAPIClient::extractYandexSearchLinks($xmlResults);
    echo "Извлечено ссылок: " . count($extractedLinks) . "\n";
    foreach ($extractedLinks as $index => $link) {
        echo ($index + 1) . ". $link\n";
    }

    echo "\n\n=== Пример 3: Поиск с ожиданием ===\n\n";
    
    // Поиск с автоматическим ожиданием результатов
    $xmlResults = $client->searchAndWait(
        queryText: 'Python машинное обучение',
        searchType: SearchType::INTERNATIONAL,
        region: Region::RUSSIA,
        maxWait: 60,  
        interval: 1,  
        nLinks: 5
    );
    
    $waitLinks = YandexSearchAPIClient::extractYandexSearchLinks($xmlResults);
    echo "Получено ссылок: " . count($waitLinks) . "\n";
    foreach ($waitLinks as $index => $link) {
        echo ($index + 1) . ". $link\n";
    }

    echo "\n\n=== Пример 4: Поиск по разным регионам ===\n\n";
    
    $regions = [
        Region::MOSCOW_AND_MOSCOW_REGION,
        Region::SAINT_PETERSBURG,
        Region::EKATERINBURG
    ];
    
    foreach ($regions as $region) {
        echo "Регион: {$region->name}\n";
        try {
            $regionLinks = $client->getLinks(
                queryText: 'рестораны',
                region: $region,
                nLinks: 3
            );
            
            foreach ($regionLinks as $index => $link) {
                echo "  " . ($index + 1) . ". $link\n";
            }
        } catch (YandexSearchAPIError $e) {
            echo "  Ошибка: " . $e->getMessage() . "\n";
        }
        echo "\n";
    }

} catch (YandexAuthError $e) {
    echo "Ошибка аутентификации: " . $e->getMessage() . "\n";
    echo "Проверьте правильность OAuth токена.\n";
} catch (YandexSearchTimeoutError $e) {
    echo "Таймаут ожидания результатов: " . $e->getMessage() . "\n";
} catch (YandexSearchAPIError $e) {
    echo "Ошибка API: " . $e->getMessage() . "\n";
} catch (\Exception $e) {
    echo "Неожиданная ошибка: " . $e->getMessage() . "\n";
    echo "Тип: " . get_class($e) . "\n";
}

