<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEvidence\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $evidenceId
 * @property int $version
 * @property string $title
 * @property string|null $project
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 * @property 'VALID'|'SCANNING'|'QUARANTINED'|'SCAN_FAILED'|'NOT_AUTO_ANALYZED'|'VALID_AUTO_ANALYZED'|null $status
 * @property list<ControlReferenceDetail>|null $linkedControls
 * @property string|null $uploadedBy
 * @property 's3'|'github'|'sharepoint'|null $connectionType
 * @property 'AUTO'|'MANUAL'|'DISABLED'|null $linkMode
 * @property 'CONTROL_EVIDENCE'|'SCAN_EVIDENCE'|'FRAMEWORK_SOURCE'|null $purpose
 * @property \Aws\Api\DateTimeResult|null $lastAutoAnalysisStartedAt
 */
class EvidenceSummary extends Shape
{
    /**
     * @param array{
     *     evidenceId: string,
     *     version: int,
     *     title: string,
     *     project?: string|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null,
     *     status?: 'VALID'|'SCANNING'|'QUARANTINED'|'SCAN_FAILED'|'NOT_AUTO_ANALYZED'|'VALID_AUTO_ANALYZED'|null,
     *     linkedControls?: list<ControlReferenceDetail>|null,
     *     uploadedBy?: string|null,
     *     connectionType?: 's3'|'github'|'sharepoint'|null,
     *     linkMode?: 'AUTO'|'MANUAL'|'DISABLED'|null,
     *     purpose?: 'CONTROL_EVIDENCE'|'SCAN_EVIDENCE'|'FRAMEWORK_SOURCE'|null,
     *     lastAutoAnalysisStartedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
