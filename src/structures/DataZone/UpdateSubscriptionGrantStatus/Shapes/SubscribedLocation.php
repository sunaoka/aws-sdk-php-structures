<?php

namespace Sunaoka\Aws\Structures\DataZone\UpdateSubscriptionGrantStatus\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $accountId
 * @property string $region
 */
class SubscribedLocation extends Shape
{
    /**
     * @param array{
     *     accountId: string,
     *     region: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
