<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IngestionStreamS3Source $S3
 */
class IngestionStreamSource extends Shape
{
    /**
     * @param array{S3: IngestionStreamS3Source} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
