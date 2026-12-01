<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListAccessControls\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EnvironmentName
 * @property 'OIDC'|'IAM_IDENTITY_CENTER'|null $ProviderType
 * @property 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS'|null $Scope
 * @property AccessControlRule|null $Rule
 * @property 'ENABLING'|'ENABLED'|'ENABLE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DISABLING'|'DISABLED'|'DISABLE_FAILED' $Status
 * @property \Aws\Api\DateTimeResult|null $EnabledAt
 */
class AccessControlSummary extends Shape
{
    /**
     * @param array{
     *     EnvironmentName: string,
     *     ProviderType?: 'OIDC'|'IAM_IDENTITY_CENTER'|null,
     *     Scope?: 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS'|null,
     *     Rule?: AccessControlRule|null,
     *     Status: 'ENABLING'|'ENABLED'|'ENABLE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DISABLING'|'DISABLED'|'DISABLE_FAILED',
     *     EnabledAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
