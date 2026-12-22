<?php

namespace Sunaoka\Aws\Structures\SecurityHub\DeleteProviderDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DeploymentId
 * @property string|null $ClientToken
 */
class DeleteProviderDeploymentRequest extends Request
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
