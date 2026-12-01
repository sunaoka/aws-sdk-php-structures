<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetIdentityProviderConfig;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $AppName
 * @property string $IdentityProviderName
 * @property Shapes\IdentityProviderConfig $IdentityProviderConfig
 * @property 'ACTIVE'|'UPDATING'|'ROLLED_BACK' $Status
 * @property string|null $StatusReason
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class GetIdentityProviderConfigResponse extends Response
{
}
