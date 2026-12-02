<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Psr\Http\Message\StreamInterface|null $byteContent
 * @property string|null $text
 * @property string|null $mimeType
 */
class RetrievedContextContent extends Shape
{
    /**
     * @param array{
     *     byteContent?: \Psr\Http\Message\StreamInterface|null,
     *     text?: string|null,
     *     mimeType?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
