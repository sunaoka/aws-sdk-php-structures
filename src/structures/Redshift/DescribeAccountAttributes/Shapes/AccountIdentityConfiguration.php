<?php

namespace Sunaoka\Aws\Structures\Redshift\DescribeAccountAttributes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AccountIdentityFederation|null $IdentityFederation
 * @property AccountSystemRolesFederation|null $SystemRolesFederation
 */
class AccountIdentityConfiguration extends Shape
{
    /**
     * @param array{
     *     IdentityFederation?: AccountIdentityFederation|null,
     *     SystemRolesFederation?: AccountSystemRolesFederation|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
