<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $ObjectsDiscovered
 * @property int|null $ObjectsIngested
 * @property int|null $ObjectsFailed
 */
class IngestionS3Statistics extends Shape
{
    /**
     * @param array{
     *     ObjectsDiscovered?: int|null,
     *     ObjectsIngested?: int|null,
     *     ObjectsFailed?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
