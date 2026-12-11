<?php

namespace Sunaoka\Aws\Structures\S3Vectors\GetVectorBucketLogging\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property LoggingEnabled|null $loggingEnabled
 */
class VectorBucketLoggingStatus extends Shape
{
    /**
     * @param array{loggingEnabled?: LoggingEnabled|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
