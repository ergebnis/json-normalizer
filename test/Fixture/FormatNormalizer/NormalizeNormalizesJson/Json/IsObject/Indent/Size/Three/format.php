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

use Ergebnis\Json\Normalizer\Format;

return Format\Format::create(
    Format\JsonEncodeOptions::fromInt(\JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE),
    Format\Indent::fromSizeAndStyle(
        3,
        'space',
    ),
    Format\NewLine::fromString(\PHP_EOL),
    true,
);
