<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max>|null $minLength
 * @property int<1, 100>|null $maxLength
 * @property SettingDefinition $itemDefinition
 */
class ArraySetting extends Shape
{
    /**
     * @param array{
     *     minLength?: int<0, max>|null,
     *     maxLength?: int<1, 100>|null,
     *     itemDefinition: SettingDefinition
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
