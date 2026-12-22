<?php

namespace Sunaoka\Aws\Structures\SecurityHub\GetProviderDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DeploymentId
 */
class GetProviderDeploymentRequest extends Request
{
    /**
     * @param array{DeploymentId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
