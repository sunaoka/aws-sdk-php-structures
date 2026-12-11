<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Bucket
 * @property string|null $BucketOwnerAccountId
 * @property string|null $KeyPrefix
 */
class IngestionJobS3Source extends Shape
{
    /**
     * @param array{
     *     Bucket: string,
     *     BucketOwnerAccountId?: string|null,
     *     KeyPrefix?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
