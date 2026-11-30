<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreFromRecoveryPoint\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IdentityFederationSetting|null $identityFederation
 * @property SystemRolesFederationSetting|null $systemRolesFederation
 */
class IdentityConfiguration extends Shape
{
    /**
     * @param array{
     *     identityFederation?: IdentityFederationSetting|null,
     *     systemRolesFederation?: SystemRolesFederationSetting|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
