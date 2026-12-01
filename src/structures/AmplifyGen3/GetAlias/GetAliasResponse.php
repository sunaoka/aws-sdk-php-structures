<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetAlias;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $AliasName
 * @property string $AliasArn
 * @property 'ENVIRONMENT'|'BRANCH'|'PULL_REQUEST' $Type
 * @property string|null $Url
 * @property list<Shapes\RoutingConfigEntry>|null $RoutingConfig
 * @property Shapes\GradualRolloutConfig|null $GradualRolloutConfig
 * @property Shapes\GradualRolloutState|null $GradualRolloutState
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class GetAliasResponse extends Response
{
}
