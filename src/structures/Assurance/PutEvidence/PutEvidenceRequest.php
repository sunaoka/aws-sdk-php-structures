<?php

namespace Sunaoka\Aws\Structures\Assurance\PutEvidence;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string|resource|\Psr\Http\Message\StreamInterface|null $content
 * @property string|null $title
 * @property string|null $description
 * @property string|null $evidenceId
 * @property string|null $contentMIMEType
 * @property string $project
 * @property string|null $reference
 * @property string|null $connectionId
 * @property list<Shapes\ControlReference>|null $controlReferences
 * @property 'AUTO'|'MANUAL'|'DISABLED'|null $linkMode
 * @property 'CONTROL_EVIDENCE'|'SCAN_EVIDENCE'|'FRAMEWORK_SOURCE'|null $purpose
 */
class PutEvidenceRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     content?: string|resource|\Psr\Http\Message\StreamInterface|null,
     *     title?: string|null,
     *     description?: string|null,
     *     evidenceId?: string|null,
     *     contentMIMEType?: string|null,
     *     project: string,
     *     reference?: string|null,
     *     connectionId?: string|null,
     *     controlReferences?: list<Shapes\ControlReference>|null,
     *     linkMode?: 'AUTO'|'MANUAL'|'DISABLED'|null,
     *     purpose?: 'CONTROL_EVIDENCE'|'SCAN_EVIDENCE'|'FRAMEWORK_SOURCE'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
