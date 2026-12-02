<?php

namespace Sunaoka\Aws\Structures\Context\CreateAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $fileType
 * @property list<string>|null $excludeTags
 * @property list<string>|null $includeTags
 * @property \Aws\Api\DateTimeResult|null $updatedAfter
 * @property \Aws\Api\DateTimeResult|null $createdAfter
 * @property int<1, 52428800>|null $maxDocumentSizeBytes
 */
class Filter extends Shape
{
    /**
     * @param array{
     *     fileType?: string|null,
     *     excludeTags?: list<string>|null,
     *     includeTags?: list<string>|null,
     *     updatedAfter?: \Aws\Api\DateTimeResult|null,
     *     createdAfter?: \Aws\Api\DateTimeResult|null,
     *     maxDocumentSizeBytes?: int<1, 52428800>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
