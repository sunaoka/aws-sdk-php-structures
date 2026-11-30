<?php

namespace Sunaoka\Aws\Structures\Redshift\DescribeAccountAttributes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS' $Mode
 */
class AccountIdentityFederation extends Shape
{
    /**
     * @param array{Mode: 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
