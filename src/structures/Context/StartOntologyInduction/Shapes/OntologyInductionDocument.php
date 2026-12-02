<?php

namespace Sunaoka\Aws\Structures\Context\StartOntologyInduction\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property 'PDF'|'TXT'|'MARKDOWN'|'CSV'|'JSON'|'YAML'|'DOC'|'DOCX'|'HTML' $contentType
 * @property string|resource|\Psr\Http\Message\StreamInterface $content
 */
class OntologyInductionDocument extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     contentType: 'PDF'|'TXT'|'MARKDOWN'|'CSV'|'JSON'|'YAML'|'DOC'|'DOCX'|'HTML',
     *     content: string|resource|\Psr\Http\Message\StreamInterface
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
