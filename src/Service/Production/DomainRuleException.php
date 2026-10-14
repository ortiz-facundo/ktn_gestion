<?php

declare(strict_types=1);

namespace App\Service\Production;

/**
 * A Production business rule refused the operation. The message is a
 * translation key (messages domain) so controllers can flash it as-is
 * through the translator.
 */
final class DomainRuleException extends \RuntimeException
{
    /** @param array<string, string> $parameters */
    public function __construct(string $translationKey, private readonly array $parameters = [])
    {
        parent::__construct($translationKey);
    }

    /** @return array<string, string> */
    public function getParameters(): array
    {
        return $this->parameters;
    }
}
