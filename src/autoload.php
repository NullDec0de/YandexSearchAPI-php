<?php

require_once __DIR__ . '/Enums.php';
require_once __DIR__ . '/Exceptions.php';
require_once __DIR__ . '/IamTokenResponse.php';
require_once __DIR__ . '/YandexSearchAPIClient.php';

// Автозагрузка для любых дополнительных классов в этом пространстве имен
spl_autoload_register(function ($class) {
    if (strpos($class, 'YandexSearchAPI\\') === 0) {
        $classPath = str_replace('YandexSearchAPI\\', '', $class);
        $filePath = __DIR__ . '/' . $classPath . '.php';

        if (file_exists($filePath)) {
            require_once $filePath;
        }
    }
});

/**
 * Инициализация глобальных алиасов классов
 */
function initYandexSearchAPIAliases() {
    static $initialized = false;

    if (!$initialized) {
        // Check if classes exist before creating aliases
        if (class_exists('YandexSearchAPI\YandexSearchAPIClient')) {
            class_alias('YandexSearchAPI\YandexSearchAPIClient', 'YandexSearchAPIClient');
        }
        if (enum_exists('YandexSearchAPI\SearchType')) {
            class_alias('YandexSearchAPI\SearchType', 'SearchType');
        }
        if (enum_exists('YandexSearchAPI\ResponseFormat')) {
            class_alias('YandexSearchAPI\ResponseFormat', 'ResponseFormat');
        }
        if (enum_exists('YandexSearchAPI\Region')) {
            class_alias('YandexSearchAPI\Region', 'Region');
        }
        if (class_exists('YandexSearchAPI\IamTokenResponse')) {
            class_alias('YandexSearchAPI\IamTokenResponse', 'IamTokenResponse');
        }
        if (class_exists('YandexSearchAPI\YandexSearchAPIError')) {
            class_alias('YandexSearchAPI\YandexSearchAPIError', 'YandexSearchAPIError');
        }
        if (class_exists('YandexSearchAPI\YandexSearchTimeoutError')) {
            class_alias('YandexSearchAPI\YandexSearchTimeoutError', 'YandexSearchTimeoutError');
        }
        if (class_exists('YandexSearchAPI\YandexAuthError')) {
            class_alias('YandexSearchAPI\YandexAuthError', 'YandexAuthError');
        }

        $initialized = true;
    }
}

// Инициализация алиасов сразу после загрузки всех классов
initYandexSearchAPIAliases();
