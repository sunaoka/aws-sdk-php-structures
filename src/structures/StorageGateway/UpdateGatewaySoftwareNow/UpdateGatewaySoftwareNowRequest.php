<?php

namespace Sunaoka\Aws\Structures\StorageGateway\UpdateGatewaySoftwareNow;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $GatewayARN
 * @property string|null $TargetSoftwareVersion
 */
class UpdateGatewaySoftwareNowRequest extends Request
{
    /**
     * @param array{
     *     GatewayARN: string,
     *     TargetSoftwareVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
