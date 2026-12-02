<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessmentReportExport;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $exportId
 * @property 'QUEUED'|'IN_PROGRESS'|'COMPLETED'|'FAILED' $status
 * @property string $framework
 * @property string $frameworkVersion
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property list<string>|null $controlIds
 * @property 'SYSTEM_ERROR'|'ENCRYPTED_CONTENT_UNREADABLE'|null $failureReason
 * @property string|null $failureMessage
 */
class GetAssessmentReportExportResponse extends Response
{
}
