<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessment;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $assessmentId
 * @property string $environment
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $project
 * @property 'SCHEDULED'|'IN_PROGRESS'|'NEEDS_ATTENTION'|'FINISHED'|'NOT_APPLICABLE'|'ERROR'|'USER_ERROR' $status
 * @property string|null $result
 * @property float|null $outcomePercentage
 * @property string|null $context
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property Shapes\OrganizationSummary|null $organizationSummary
 * @property 'SCHEDULE'|'DETECTED_CHANGE'|'USER_ACTION'|null $trigger
 */
class GetAssessmentResponse extends Response
{
}
