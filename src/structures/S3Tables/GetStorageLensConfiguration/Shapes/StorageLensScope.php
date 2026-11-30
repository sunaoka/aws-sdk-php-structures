<?php

namespace Sunaoka\Aws\Structures\S3Tables\GetStorageLensConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $tableBuckets
 * @property list<string>|null $regions
 */
class StorageLensScope extends Shape
{
    /**
     * @param array{
     *     tableBuckets?: list<string>|null,
     *     regions?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
