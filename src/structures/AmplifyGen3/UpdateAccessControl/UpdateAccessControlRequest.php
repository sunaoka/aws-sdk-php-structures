<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAccessControl;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS'|null $Scope
 * @property Shapes\AccessControlRule|null $Rule
 * @property string|null $ClientToken
 */
class UpdateAccessControlRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     Scope?: 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS'|null,
     *     Rule?: Shapes\AccessControlRule|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
