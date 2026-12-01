<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateNetworkConnector;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkConnectorName
 * @property list<string>|null $SubnetIds
 * @property list<string>|null $SecurityGroupIds
 * @property string|null $NetworkConnectorRoleArn
 */
class UpdateNetworkConnectorRequest extends Request
{
    /**
     * @param array{
     *     NetworkConnectorName: string,
     *     SubnetIds?: list<string>|null,
     *     SecurityGroupIds?: list<string>|null,
     *     NetworkConnectorRoleArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
