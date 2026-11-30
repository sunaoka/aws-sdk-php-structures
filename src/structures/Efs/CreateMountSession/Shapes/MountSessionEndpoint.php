<?php

namespace Sunaoka\Aws\Structures\Efs\CreateMountSession\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $AvailabilityZoneId
 * @property string|null $Ipv4Address
 * @property string|null $Ipv6Address
 * @property int|null $Port
 * @property string|null $MountToken
 * @property \Aws\Api\DateTimeResult|null $IssuedAt
 */
class MountSessionEndpoint extends Shape
{
    /**
     * @param array{
     *     AvailabilityZoneId?: string|null,
     *     Ipv4Address?: string|null,
     *     Ipv6Address?: string|null,
     *     Port?: int|null,
     *     MountToken?: string|null,
     *     IssuedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
