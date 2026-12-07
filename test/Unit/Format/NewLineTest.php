<?php

declare(strict_types=1);

/**
 * Copyright (c) 2018-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/json-normalizer
 */

namespace Ergebnis\Json\Normalizer\Test\Unit\Format;

use Ergebnis\Json\Json;
use Ergebnis\Json\Normalizer\Exception;
use Ergebnis\Json\Normalizer\Format;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\Json\Normalizer\Format\NewLine
 *
 * @uses \Ergebnis\Json\Normalizer\Exception\InvalidNewLineString
 */
final class NewLineTest extends Framework\TestCase
{
    /**
     * @dataProvider provideInvalidNewLineString
     */
    public function testFromStringRejectsInvalidNewLineString(string $string): void
    {
        $this->expectException(Exception\InvalidNewLineString::class);
        $this->expectExceptionMessage(\sprintf('"%s" is not a valid new-line character sequence.', $string));

        Format\NewLine::fromString($string);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideInvalidNewLineString(): iterable
    {
        $values = [
            'form-feed' => "\f",
            'next-line' => "\x85",
            'space' => ' ',
            'space-carriage-return-line-feed-space' => " \r\n ",
            'space-carriage-return-space' => " \r ",
            'space-line-feed-space' => " \n ",
            'tab' => "\t",
            'vertical-tab' => "\x0b",
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValidNewLineString
     */
    public function testFromStringReturnsNewLine(string $string): void
    {
        $newLine = Format\NewLine::fromString($string);

        self::assertSame($string, $newLine->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValidNewLineString(): iterable
    {
        $values = [
            'carriage-return' => "\r",
            'carriage-return-line-feed' => "\r\n",
            'line-feed' => "\n",
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testFromJsonReturnsFormatWithDefaultNewLineIfNoneFound(): void
    {
        $encoded = '{"foo": "bar"}';

        $json = Json::fromString($encoded);

        $newLine = Format\NewLine::fromJson($json);

        self::assertSame(\PHP_EOL, $newLine->toString());
    }

    /**
     * @dataProvider provideNewLine
     */
    public function testFromFormatReturnsFormatWithNewLineSniffedFromArray(string $newLineString): void
    {
        $json = Json::fromString(<<<JSON
            ["foo",{$newLineString}"bar"]
            JSON);

        $newLine = Format\NewLine::fromJson($json);

        self::assertSame($newLineString, $newLine->toString());
    }

    /**
     * @dataProvider provideNewLine
     */
    public function testFromFormatReturnsFormatWithNewLineNewLineSniffedFromObject(string $newLineString): void
    {
        $json = Json::fromString(<<<JSON
            {"foo": 9000,{$newLineString}"bar": 123}
            JSON);

        $newLine = Format\NewLine::fromJson($json);

        self::assertSame($newLineString, $newLine->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideNewLine(): iterable
    {
        $values = [
            'carriage-return' => "\r",
            'carriage-return-line-feed' => "\r\n",
            'line-feed' => "\n",
        ];

        foreach ($values as $key => $newLine) {
            yield $key => [
                $newLine,
            ];
        }
    }
}
