<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeRule\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AI_AGENT'|'LEX_BOT' $ParticipantType
 * @property 'ALL'|'SPECIFIC' $SelectionMode
 * @property list<string>|null $ParticipantIdentifiers
 */
class AutoEvaluationParticipantSelection extends Shape
{
    /**
     * @param array{
     *     ParticipantType: 'AI_AGENT'|'LEX_BOT',
     *     SelectionMode: 'ALL'|'SPECIFIC',
     *     ParticipantIdentifiers?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
