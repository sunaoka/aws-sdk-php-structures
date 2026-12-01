<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateIntegrationConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ClusterArn
 * @property string $DatabaseUser
 */
class DsqlConfiguration extends Shape
{
    /**
     * @param array{
     *     ClusterArn: string,
     *     DatabaseUser: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
