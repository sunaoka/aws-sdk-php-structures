<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAnnotation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $assessmentId
 * @property string $evidenceId
 * @property int $evidenceVersion
 */
class GetAnnotationRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     assessmentId: string,
     *     evidenceId: string,
     *     evidenceVersion: int
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
