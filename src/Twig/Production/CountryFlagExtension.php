<?php

declare(strict_types=1);

namespace App\Twig\Production;

use Twig\Attribute\AsTwigFilter;

final class CountryFlagExtension
{
    /** ISO 3166-1 alpha-2 code → flag emoji (regional indicator pair), e.g. "GR" → 🇬🇷. */
    #[AsTwigFilter('country_flag')]
    public function flag(?string $code): string
    {
        if ($code === null || !preg_match('/^[A-Z]{2}$/', $code)) {
            return '';
        }
        return mb_chr(0x1F1E6 + ord($code[0]) - 65) . mb_chr(0x1F1E6 + ord($code[1]) - 65);
    }
}
