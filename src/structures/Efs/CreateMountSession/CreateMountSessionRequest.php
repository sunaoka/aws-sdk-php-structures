<?php

namespace Sunaoka\Aws\Structures\Efs\CreateMountSession;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $FileSystemId
 * @property string|null $PreferredAvailabilityZoneId
 * @property 'AWS_NETWORK'|'EXTERNAL_NETWORK'|null $NetworkOrigin
 */
class CreateMountSessionRequest extends Request
{
    /**
     * @param array{
     *     FileSystemId: string,
     *     PreferredAvailabilityZoneId?: string|null,
     *     NetworkOrigin?: 'AWS_NETWORK'|'EXTERNAL_NETWORK'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
