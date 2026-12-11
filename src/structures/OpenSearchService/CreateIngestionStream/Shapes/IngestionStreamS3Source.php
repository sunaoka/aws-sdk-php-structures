<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $SqsArn
 * @property list<IngestionStreamBucketConfig>|null $Buckets
 */
class IngestionStreamS3Source extends Shape
{
    /**
     * @param array{
     *     SqsArn: string,
     *     Buckets?: list<IngestionStreamBucketConfig>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
