<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeRule\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EvaluationFormId
 * @property AutoEvaluationParticipantSelection|null $ParticipantSelection
 */
class SubmitAutoEvaluationActionDefinition extends Shape
{
    /**
     * @param array{
     *     EvaluationFormId: string,
     *     ParticipantSelection?: AutoEvaluationParticipantSelection|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
