<?php

declare(strict_types=1);

namespace Ruhrcoder\RcStructuredData\Schema;

/**
 * Bringt ein `uploadDate` in die Form, die Google ohne Hinweis annimmt: ISO 8601 mit Uhrzeit und Zeitzone.
 *
 * Von Hand gepflegte Werte stehen meist als reines Datum im Feld („2017-04-10“, mitunter „10.04.2017“). Google nimmt
 * sie an, meldet in der Search Console aber „Zeitzone in Datum/Uhrzeit-Attribut fehlt“ bzw. einen ungültigen Wert.
 * Ein reines Datum wird deshalb zu Mitternacht UTC; der Tag bleibt derselbe, und eine Zeitzone des Shops muss dafür
 * nicht geraten werden. Eine Uhrzeit ohne Zeitzone gilt ebenfalls als UTC. Was sich nicht lesen lässt, bleibt
 * unverändert: Es zu verwerfen, nähme dem Video das Pflichtfeld.
 */
final class UploadDate
{
    private const DATE_ONLY = '/^(\d{4})-(\d{2})-(\d{2})$/';
    private const GERMAN_DATE = '/^(\d{1,2})\.(\d{1,2})\.(\d{4})$/';
    private const DATE_TIME_WITHOUT_ZONE = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2}(\.\d+)?)?$/';

    public static function normalize(string $value): string
    {
        $value = trim($value);

        if (preg_match(self::DATE_ONLY, $value, $m) === 1) {
            return self::midnight((int) $m[1], (int) $m[2], (int) $m[3], $value);
        }
        if (preg_match(self::GERMAN_DATE, $value, $m) === 1) {
            return self::midnight((int) $m[3], (int) $m[2], (int) $m[1], $value);
        }
        if (preg_match(self::DATE_TIME_WITHOUT_ZONE, $value) === 1) {
            return $value . '+00:00';
        }

        return $value;
    }

    private static function midnight(int $year, int $month, int $day, string $original): string
    {
        if (!checkdate($month, $day, $year)) {
            return $original;
        }

        return \sprintf('%04d-%02d-%02dT00:00:00+00:00', $year, $month, $day);
    }
}
