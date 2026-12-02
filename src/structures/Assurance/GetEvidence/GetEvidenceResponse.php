<?php

namespace Sunaoka\Aws\Structures\Assurance\GetEvidence;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $evidenceId
 * @property int $version
 * @property string $title
 * @property string|null $description
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 * @property 'VALID'|'SCANNING'|'QUARANTINED'|'SCAN_FAILED'|'NOT_AUTO_ANALYZED'|'VALID_AUTO_ANALYZED'|null $status
 * @property string|null $checksum
 * @property string|null $reference
 * @property list<Shapes\ControlReferenceDetail>|null $linkedControls
 * @property string|null $uploadedBy
 * @property 'AUTO'|'MANUAL'|'DISABLED'|null $linkMode
 * @property 'CONTROL_EVIDENCE'|'SCAN_EVIDENCE'|'FRAMEWORK_SOURCE'|null $purpose
 * @property \Aws\Api\DateTimeResult|null $lastAutoAnalysisStartedAt
 */
class GetEvidenceResponse extends Response
{
}
