<?php

declare(strict_types=1);

namespace Ruhrcoder\RcStructuredData\Tests\Unit\Schema;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Ruhrcoder\RcStructuredData\Schema\UploadDate;

/**
 * Die Search Console meldete 20 Seiten mit `uploadDate` ohne Zeitzone: von Hand gepflegte reine Datumsangaben.
 */
final class UploadDateTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function values(): iterable
    {
        yield 'reines Datum' => ['2017-04-10', '2017-04-10T00:00:00+00:00'];
        yield 'deutsche Schreibweise' => ['10.04.2017', '2017-04-10T00:00:00+00:00'];
        yield 'deutsch ohne führende Null' => ['1.4.2017', '2017-04-01T00:00:00+00:00'];
        yield 'Leerzeichen am Rand' => [' 2017-04-10 ', '2017-04-10T00:00:00+00:00'];
        yield 'Uhrzeit ohne Zone' => ['2017-02-27T10:00:00', '2017-02-27T10:00:00+00:00'];
        yield 'Uhrzeit ohne Sekunden' => ['2017-02-27T10:00', '2017-02-27T10:00+00:00'];
        yield 'mit Zone bleibt' => ['2017-02-27T10:00:00+01:00', '2017-02-27T10:00:00+01:00'];
        yield 'UTC mit Z bleibt' => ['2017-09-16T11:26:23Z', '2017-09-16T11:26:23Z'];
        yield 'unmögliches Datum bleibt' => ['2017-02-30', '2017-02-30'];
        yield 'Unlesbares bleibt' => ['irgendwann 2017', 'irgendwann 2017'];
    }

    #[DataProvider('values')]
    public function testNormalizesToIso8601WithZone(string $input, string $expected): void
    {
        static::assertSame($expected, UploadDate::normalize($input));
    }
}
