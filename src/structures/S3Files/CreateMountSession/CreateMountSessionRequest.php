<?php

namespace Sunaoka\Aws\Structures\S3Files\CreateMountSession;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $fileSystemId
 * @property string|null $preferredAvailabilityZoneId
 * @property 'AWS_NETWORK'|'EXTERNAL_NETWORK'|null $networkOrigin
 */
class CreateMountSessionRequest extends Request
{
    /**
     * @param array{
     *     fileSystemId: string,
     *     preferredAvailabilityZoneId?: string|null,
     *     networkOrigin?: 'AWS_NETWORK'|'EXTERNAL_NETWORK'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
