<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAnnotation;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $assessmentId
 * @property string $evidenceId
 * @property int $evidenceVersion
 * @property string|null $notes
 * @property \Aws\Api\DateTimeResult|null $createdAt
 */
class GetAnnotationResponse extends Response
{
}
