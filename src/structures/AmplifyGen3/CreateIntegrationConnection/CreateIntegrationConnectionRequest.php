<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateIntegrationConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $IntegrationArn
 * @property string $EnvironmentArn
 */
class CreateIntegrationConnectionRequest extends Request
{
    /**
     * @param array{
     *     IntegrationArn: string,
     *     EnvironmentArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
