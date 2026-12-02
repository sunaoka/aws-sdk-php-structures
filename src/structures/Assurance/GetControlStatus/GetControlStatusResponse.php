<?php

namespace Sunaoka\Aws\Structures\Assurance\GetControlStatus;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $controlId
 * @property string|null $controlGroupId
 * @property 'COMPLIANT'|'NEEDS_ATTENTION'|'NOT_APPLICABLE'|'NOT_ASSESSED' $status
 * @property double|null $outcomePercentage
 * @property int $applicableRequirementCount
 * @property int $excludedRequirementCount
 * @property Shapes\StatusOverride|null $statusOverride
 * @property string|null $lastAssessmentId
 * @property \Aws\Api\DateTimeResult|null $lastAssessedAt
 * @property 'SCHEDULED'|'IN_PROGRESS'|'NEEDS_ATTENTION'|'FINISHED'|'NOT_APPLICABLE'|'ERROR'|'USER_ERROR'|null $lastAssessmentStatus
 * @property list<Shapes\RequirementStatus> $requirementStatuses
 */
class GetControlStatusResponse extends Response
{
}
