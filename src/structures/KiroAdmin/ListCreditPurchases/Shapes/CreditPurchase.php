<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListCreditPurchases\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $entitlementId
 * @property int<1, max> $quantity
 * @property 'ACTIVE'|'CANCELLED' $status
 * @property 'MANUAL'|null $source
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 */
class CreditPurchase extends Shape
{
    /**
     * @param array{
     *     entitlementId: string,
     *     quantity: int<1, max>,
     *     status: 'ACTIVE'|'CANCELLED',
     *     source?: 'MANUAL'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     expiresAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
