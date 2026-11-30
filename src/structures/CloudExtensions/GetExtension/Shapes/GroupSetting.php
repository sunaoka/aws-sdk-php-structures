<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<Setting> $settings
 * @property list<Capability>|null $capabilities
 */
class GroupSetting extends Shape
{
    /**
     * @param array{
     *     settings: list<Setting>,
     *     capabilities?: list<Capability>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
