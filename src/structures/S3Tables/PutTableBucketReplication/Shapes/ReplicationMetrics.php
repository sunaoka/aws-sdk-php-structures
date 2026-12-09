<?php

namespace Sunaoka\Aws\Structures\S3Tables\PutTableBucketReplication\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'enabled'|'disabled' $status
 */
class ReplicationMetrics extends Shape
{
    /**
     * @param array{status: 'enabled'|'disabled'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
