<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateNetworkConnector;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkConnectorName
 * @property list<string> $SubnetIds
 * @property list<string> $SecurityGroupIds
 * @property string $NetworkConnectorRoleArn
 * @property array<string, string>|null $Tags
 */
class CreateNetworkConnectorRequest extends Request
{
    /**
     * @param array{
     *     NetworkConnectorName: string,
     *     SubnetIds: list<string>,
     *     SecurityGroupIds: list<string>,
     *     NetworkConnectorRoleArn: string,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
