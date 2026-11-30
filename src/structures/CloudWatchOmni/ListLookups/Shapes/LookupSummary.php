<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListLookups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property string $arn
 * @property string|null $description
 * @property list<string> $columns
 * @property int $rowCount
 * @property int $sizeBytes
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class LookupSummary extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     arn: string,
     *     description?: string|null,
     *     columns: list<string>,
     *     rowCount: int,
     *     sizeBytes: int,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
