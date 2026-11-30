<?php

namespace Sunaoka\Aws\Structures\Glue\UpdateCatalog\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED' $Status
 * @property int<1440, 10080>|null $RefreshIntervalMinutes
 * @property ManagedCrawlerDetails|null $ManagedCrawlerDetails
 */
class LineageSyncConfiguration extends Shape
{
    /**
     * @param array{
     *     Status: 'ENABLED'|'DISABLED',
     *     RefreshIntervalMinutes?: int<1440, 10080>|null,
     *     ManagedCrawlerDetails?: ManagedCrawlerDetails|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
