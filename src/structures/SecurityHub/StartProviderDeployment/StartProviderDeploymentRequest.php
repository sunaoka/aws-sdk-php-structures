<?php

namespace Sunaoka\Aws\Structures\SecurityHub\StartProviderDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DeploymentId
 * @property string|null $ClientToken
 */
class StartProviderDeploymentRequest extends Request
{
    /**
     * @param array{
     *     DeploymentId: string,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
