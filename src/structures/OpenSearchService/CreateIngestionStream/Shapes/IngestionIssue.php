<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'SOURCE_ACCESS_DENIED'|'SOURCE_RESOURCE_NOT_FOUND'|'DESTINATION_ACCESS_DENIED'|'DESTINATION_RESOURCE_NOT_FOUND'|'INTERNAL_SERVER_ERROR'|null $Code
 * @property string|null $Message
 */
class IngestionIssue extends Shape
{
    /**
     * @param array{
     *     Code?: 'SOURCE_ACCESS_DENIED'|'SOURCE_RESOURCE_NOT_FOUND'|'DESTINATION_ACCESS_DENIED'|'DESTINATION_RESOURCE_NOT_FOUND'|'INTERNAL_SERVER_ERROR'|null,
     *     Message?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
