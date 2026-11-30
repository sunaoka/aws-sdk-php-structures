<?php

namespace Sunaoka\Aws\Structures\S3\PutBucketDefaultStorageClass\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'STANDARD'|'INTELLIGENT_TIERING' $DefaultStorageClass
 */
class DefaultStorageClassConfiguration extends Shape
{
    /**
     * @param array{DefaultStorageClass: 'STANDARD'|'INTELLIGENT_TIERING'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
