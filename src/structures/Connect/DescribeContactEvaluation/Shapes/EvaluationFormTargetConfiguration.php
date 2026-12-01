<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeContactEvaluation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AGENT'|'AUTOMATED'|'CUSTOMER' $ContactInteractionType
 * @property 'LEX_BOT'|'AI_AGENT'|'SYSTEM'|null $AutomatedParticipantRole
 */
class EvaluationFormTargetConfiguration extends Shape
{
    /**
     * @param array{
     *     ContactInteractionType: 'AGENT'|'AUTOMATED'|'CUSTOMER',
     *     AutomatedParticipantRole?: 'LEX_BOT'|'AI_AGENT'|'SYSTEM'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
