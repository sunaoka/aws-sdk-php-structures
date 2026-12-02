<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ORGANIZATION'|'ACCOUNT' $scope
 * @property bool $enabled
 */
class AutoDetectionConfiguration extends Shape
{
    /**
     * @param array{
     *     scope: 'ORGANIZATION'|'ACCOUNT',
     *     enabled: bool
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
