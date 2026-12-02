<?php

namespace Sunaoka\Aws\Structures\Assurance\StartAssessment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string|null $controlId
 * @property string $project
 * @property string|null $context
 */
class StartAssessmentRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId?: string|null,
     *     project: string,
     *     context?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
