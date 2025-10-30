<?php

namespace YandexSearchAPI;

/**
 * Базовое исключение
 */
class YandexSearchAPIError extends \Exception
{
    public function __construct(string $message = "", int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

/**
 * Время ожидания результатов истекло
 */
class YandexSearchTimeoutError extends YandexSearchAPIError
{
    public function __construct(string $message = "Timeout waiting for search results", int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

/**
 * Ошибка аутентификации
 */
class YandexAuthError extends YandexSearchAPIError
{
    public function __construct(string $message = "Authentication error", int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
