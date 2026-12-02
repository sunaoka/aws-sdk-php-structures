<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'framework'|'framework-version'|'control-id'|'assessment-id'|'status' $name
 * @property list<string> $values
 */
class AssessmentFilter extends Shape
{
    /**
     * @param array{
     *     name: 'framework'|'framework-version'|'control-id'|'assessment-id'|'status',
     *     values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
