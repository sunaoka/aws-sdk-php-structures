<?php

namespace Sunaoka\Aws\Structures\Acm\PutInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'TRUSTED_ACCESS_DISABLED'|'INTERNAL_FAILURE' $Code
 * @property string|null $Message
 */
class ProvisioningStatusReason extends Shape
{
    /**
     * @param array{
     *     Code: 'TRUSTED_ACCESS_DISABLED'|'INTERNAL_FAILURE',
     *     Message?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
