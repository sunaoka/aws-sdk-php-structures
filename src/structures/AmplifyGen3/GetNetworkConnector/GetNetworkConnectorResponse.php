<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetNetworkConnector;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $NetworkConnectorName
 * @property string $NetworkConnectorArn
 * @property list<string> $SubnetIds
 * @property list<string> $SecurityGroupIds
 * @property string $NetworkConnectorRoleArn
 * @property 'CREATING'|'ACTIVE'|'CREATE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DELETING'|'DELETE_FAILED' $Status
 * @property string|null $StatusReason
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class GetNetworkConnectorResponse extends Response
{
}
