<?php

namespace App\Support;

class ProfanityDetector
{
    /**
     * Common Indonesian & English harsh/profane words for moderation flagging.
     *
     * @var list<string>
     */
    private const array WORDS = [
        'anjing',
        'anjir',
        'anjrit',
        'bangsat',
        'bajingan',
        'kontol',
        'memek',
        'ngentot',
        'pepek',
        'perek',
        'lonte',
        'tolol',
        'goblok',
        'goblog',
        'bodoh',
        'bego',
        'asu',
        'brengsek',
        'kampret',
        'keparat',
        'setan',
        'jancok',
        'jancuk',
        'sialan',
        'bacot',
        'tai',
        'taik',
        'penipu',
        'sampah',
        'fuck',
        'shit',
        'bitch',
        'asshole',
        'bastard',
        'cunt',
        'idiot',
        'stupid',
        'scam',
    ];

    /**
     * @return list<string>
     */
    public static function words(): array
    {
        return self::WORDS;
    }

    /**
     * @return list<string>
     */
    public static function matched(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        $pattern = '/\b('.implode('|', array_map(static fn (string $word): string => preg_quote($word, '/'), self::WORDS)).')\b/iu';

        if (! preg_match_all($pattern, $text, $matches)) {
            return [];
        }

        /** @var list<string> $unique */
        $unique = array_values(array_unique(array_map('mb_strtolower', $matches[1])));

        return $unique;
    }

    public static function contains(?string $text): bool
    {
        return self::matched($text) !== [];
    }
}
