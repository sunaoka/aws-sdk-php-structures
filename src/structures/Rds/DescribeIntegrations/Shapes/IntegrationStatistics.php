<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeIntegrations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $ReplicationLagMilliseconds
 * @property int|null $TablesReplicating
 * @property int|null $TablesErrored
 * @property int|null $TablesDropped
 */
class IntegrationStatistics extends Shape
{
    /**
     * @param array{
     *     ReplicationLagMilliseconds?: int|null,
     *     TablesReplicating?: int|null,
     *     TablesErrored?: int|null,
     *     TablesDropped?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
