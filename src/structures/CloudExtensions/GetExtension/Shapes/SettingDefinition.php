<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property StringSetting|null $string
 * @property IntegerSetting|null $integer
 * @property FloatSetting|null $float
 * @property BooleanSetting|null $boolean
 * @property ArraySetting|null $array
 * @property GroupSetting|null $group
 */
class SettingDefinition extends Shape
{
    /**
     * @param array{
     *     string?: StringSetting|null,
     *     integer?: IntegerSetting|null,
     *     float?: FloatSetting|null,
     *     boolean?: BooleanSetting|null,
     *     array?: ArraySetting|null,
     *     group?: GroupSetting|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
