<?php

namespace Sunaoka\Aws\Structures\Context\GetOntologyInduction\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property int|null $sizeBytes
 * @property 'PDF'|'TXT'|'MARKDOWN'|'CSV'|'JSON'|'YAML'|'DOC'|'DOCX'|'HTML'|null $contentType
 */
class OntologyInductionDocumentSummary extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     sizeBytes?: int|null,
     *     contentType?: 'PDF'|'TXT'|'MARKDOWN'|'CSV'|'JSON'|'YAML'|'DOC'|'DOCX'|'HTML'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
