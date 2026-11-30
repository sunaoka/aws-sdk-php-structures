<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $default
 * @property 'arn'|'filepath'|null $format
 * @property string|null $pattern
 * @property list<string>|null $enum
 * @property int<0, max>|null $minLength
 * @property int<0, max>|null $maxLength
 */
class StringSetting extends Shape
{
    /**
     * @param array{
     *     default?: string|null,
     *     format?: 'arn'|'filepath'|null,
     *     pattern?: string|null,
     *     enum?: list<string>|null,
     *     minLength?: int<0, max>|null,
     *     maxLength?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
