<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IngestionS3Statistics|null $S3
 */
class IngestionStatistics extends Shape
{
    /**
     * @param array{S3?: IngestionS3Statistics|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
