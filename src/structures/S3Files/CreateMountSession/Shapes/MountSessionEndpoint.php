<?php

namespace Sunaoka\Aws\Structures\S3Files\CreateMountSession\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $availabilityZoneId
 * @property string|null $ipv4Address
 * @property string|null $ipv6Address
 * @property int|null $port
 * @property string|null $mountToken
 * @property \Aws\Api\DateTimeResult|null $issuedAt
 */
class MountSessionEndpoint extends Shape
{
    /**
     * @param array{
     *     availabilityZoneId?: string|null,
     *     ipv4Address?: string|null,
     *     ipv6Address?: string|null,
     *     port?: int|null,
     *     mountToken?: string|null,
     *     issuedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
