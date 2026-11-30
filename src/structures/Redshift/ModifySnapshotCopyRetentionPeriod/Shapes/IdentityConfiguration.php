<?php

namespace Sunaoka\Aws\Structures\Redshift\ModifySnapshotCopyRetentionPeriod\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IdentityFederationSetting|null $IdentityFederation
 * @property SystemRolesFederationSetting|null $SystemRolesFederation
 */
class IdentityConfiguration extends Shape
{
    /**
     * @param array{
     *     IdentityFederation?: IdentityFederationSetting|null,
     *     SystemRolesFederation?: SystemRolesFederationSetting|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
