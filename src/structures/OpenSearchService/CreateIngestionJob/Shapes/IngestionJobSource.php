<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IngestionJobS3Source $S3
 */
class IngestionJobSource extends Shape
{
    /**
     * @param array{S3: IngestionJobS3Source} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
