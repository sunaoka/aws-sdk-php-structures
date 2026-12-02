<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessmentOutcomes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $controlId
 * @property float|null $outcomePercentage
 */
class AssessmentOutcomeEntry extends Shape
{
    /**
     * @param array{
     *     controlId?: string|null,
     *     outcomePercentage?: float|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
