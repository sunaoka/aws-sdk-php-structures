<?php

namespace Sunaoka\Aws\Structures\MarketplaceReporting\ListDataSubscriptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $dataSubscriptionIdentifier
 * @property string $datasetIdentifier
 */
class DataSubscriptionSummary extends Shape
{
    /**
     * @param array{
     *     dataSubscriptionIdentifier: string,
     *     datasetIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
