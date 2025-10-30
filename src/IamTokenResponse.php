<?php

namespace YandexSearchAPI;

/**
 * Модель ответа IAM токена
 */
class IamTokenResponse
{
    public function __construct(
        public readonly string $iamToken,
        public readonly \DateTimeImmutable $expiresAt
    ) {}

    /**
     * Создание из массива ответа
     * 
     * @param array $data Массив данных ответа
     * @return self
     * @throws \InvalidArgumentException Если данные некорректны
     */
    public static function fromArray(array $data): self
    {
        return new self(
            iamToken: $data['iamToken'],
            expiresAt: new \DateTimeImmutable($data['expiresAt'])
        );
    }

    /**
     * Проверка, если токен просрочен
     * 
     * @return bool
     * @throws \InvalidArgumentException Если дата некорректна
     */
    public function isExpired(): bool
    {
        return $this->expiresAt <= new \DateTimeImmutable();
    }
}
