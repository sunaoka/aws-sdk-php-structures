<?php

namespace Sunaoka\Aws\Structures\Context\StartTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property 'CSV'|'JSON'|'YAML'|'MARKDOWN'|'SQL'|'TXT' $contentType
 * @property string|resource|\Psr\Http\Message\StreamInterface $content
 */
class InputDocument extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     contentType: 'CSV'|'JSON'|'YAML'|'MARKDOWN'|'SQL'|'TXT',
     *     content: string|resource|\Psr\Http\Message\StreamInterface
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
