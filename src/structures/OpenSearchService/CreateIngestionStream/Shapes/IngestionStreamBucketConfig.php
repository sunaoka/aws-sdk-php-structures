<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Bucket
 * @property string|null $BucketOwnerAccountId
 * @property 'ENABLED'|'DISABLED'|null $InitialScan
 */
class IngestionStreamBucketConfig extends Shape
{
    /**
     * @param array{
     *     Bucket: string,
     *     BucketOwnerAccountId?: string|null,
     *     InitialScan?: 'ENABLED'|'DISABLED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
