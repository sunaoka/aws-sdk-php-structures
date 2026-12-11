<?php

namespace Sunaoka\Aws\Structures\S3Vectors\PutVectorBucketLogging;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $vectorBucketName
 * @property string|null $vectorBucketArn
 * @property Shapes\VectorBucketLoggingStatus $vectorBucketLoggingStatus
 */
class PutVectorBucketLoggingRequest extends Request
{
    /**
     * @param array{
     *     vectorBucketName?: string|null,
     *     vectorBucketArn?: string|null,
     *     vectorBucketLoggingStatus: Shapes\VectorBucketLoggingStatus
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
