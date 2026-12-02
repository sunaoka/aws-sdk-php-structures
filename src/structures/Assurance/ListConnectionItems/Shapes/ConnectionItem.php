<?php

namespace Sunaoka\Aws\Structures\Assurance\ListConnectionItems\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property 'REPOSITORY'|'SITE'|'LIBRARY'|'FOLDER'|'FILE' $kind
 * @property string $name
 * @property string|null $url
 * @property int|null $sizeBytes
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class ConnectionItem extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     kind: 'REPOSITORY'|'SITE'|'LIBRARY'|'FOLDER'|'FILE',
     *     name: string,
     *     url?: string|null,
     *     sizeBytes?: int|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
