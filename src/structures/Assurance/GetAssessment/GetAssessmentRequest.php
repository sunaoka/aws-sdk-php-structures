<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $project
 * @property string $assessmentId
 */
class GetAssessmentRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     project: string,
     *     assessmentId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
