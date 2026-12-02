<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateExpressConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $vpcEndpointId
 * @property string|null $vpcId
 * @property list<NetworkInterface>|null $networkInterfaces
 */
class VpcEndpoint extends Shape
{
    /**
     * @param array{
     *     vpcEndpointId?: string|null,
     *     vpcId?: string|null,
     *     networkInterfaces?: list<NetworkInterface>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
