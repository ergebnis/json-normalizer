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

namespace Ergebnis\Json\Normalizer\Rule\Vendor\Composer\VersionConstraint;

use Ergebnis\Json\Normalizer\Context;
use Ergebnis\Json\Normalizer\Rule;
use Ergebnis\Json\Parser;

final class NormalizeSeparators implements Rule
{
    private function __construct()
    {
    }

    public static function create(): self
    {
        return new self();
    }

    public function name(): Rule\Name
    {
        return Rule\Name::fromString('vendor/composer/version-constraint/normalize-separators');
    }

    public function target(): Rule\Target
    {
        return Constraints::target();
    }

    public function definition(): Rule\Definition
    {
        return Rule\Definition::create(
            'Separates or-constraints with `||` and and-constraints with a space.',
            Rule\Example::create(
                <<<'JSON'
                    {
                        "require": {
                            "ergebnis/json-normalizer": ">=4.0,<4.5|^5.0"
                        }
                    }

                    JSON,
                <<<'JSON'
                    {
                        "require": {
                            "ergebnis/json-normalizer": ">=4.0 <4.5 || ^5.0"
                        }
                    }

                    JSON,
            ),
        );
    }

    public function apply(
        Parser\Node\Node $node,
        Context $context
    ): Rule\Action {
        if (!$node instanceof Parser\Node\StringNode) {
            return Rule\Action::keep();
        }

        $versionConstraint = $node->toString();

        if (!Constraints::isParsable($versionConstraint)) {
            return Rule\Action::keep();
        }

        $normalized = Constraints::joinOrConstraints(...\array_map(static function (string $orConstraint): string {
            return Constraints::joinAndConstraints(...Constraints::splitIntoAndConstraints($orConstraint));
        }, Constraints::splitIntoOrConstraints($versionConstraint)));

        if ($normalized === $versionConstraint) {
            return Rule\Action::keep();
        }

        return Rule\Action::replace(Parser\Node\StringNode::fromString($normalized));
    }
}
