<?php

namespace Sunaoka\Aws\Structures\S3Tables\GetTableBucketReplication\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $destinationTableBucketARN
 * @property ReplicationMetrics|null $metrics
 */
class ReplicationDestination extends Shape
{
    /**
     * @param array{
     *     destinationTableBucketARN: string,
     *     metrics?: ReplicationMetrics|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
