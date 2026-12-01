<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetAccessControl;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property 'OIDC'|'IAM_IDENTITY_CENTER'|null $ProviderType
 * @property 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS'|null $Scope
 * @property Shapes\AccessControlRule|null $Rule
 * @property 'ENABLING'|'ENABLED'|'ENABLE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DISABLING'|'DISABLED'|'DISABLE_FAILED' $Status
 * @property string|null $StatusReason
 * @property \Aws\Api\DateTimeResult|null $EnabledAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class GetAccessControlResponse extends Response
{
}
