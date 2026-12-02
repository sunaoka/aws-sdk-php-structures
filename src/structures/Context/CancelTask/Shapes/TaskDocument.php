<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property int<1, max> $sizeBytes
 * @property 'CSV'|'JSON'|'YAML'|'MARKDOWN'|'SQL'|'TXT' $contentType
 */
class TaskDocument extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     sizeBytes: int<1, max>,
     *     contentType: 'CSV'|'JSON'|'YAML'|'MARKDOWN'|'SQL'|'TXT'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
