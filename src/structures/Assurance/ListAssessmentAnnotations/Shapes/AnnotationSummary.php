<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessmentAnnotations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $environment
 * @property string $evidenceId
 * @property int $evidenceVersion
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $assessmentId
 */
class AnnotationSummary extends Shape
{
    /**
     * @param array{
     *     environment: string,
     *     evidenceId: string,
     *     evidenceVersion: int,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     assessmentId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
