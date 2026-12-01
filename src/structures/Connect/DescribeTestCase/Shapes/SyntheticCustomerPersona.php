<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeTestCase\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Name
 * @property 'STANDARD'|'VERBOSE'|'CONCISE'|'TERSE'|null $CommunicationStyle
 * @property string|null $Language
 * @property string|null $Voice
 * @property 'STANDARD'|'NEURAL'|'GENERATIVE'|null $VoiceEngine
 * @property string|null $DomainKnowledge
 * @property 'NEUTRAL'|'FRUSTRATED'|'ANGRY'|'ANXIOUS'|'HAPPY'|'CONFUSED'|null $EmotionalState
 * @property 'NEUTRAL'|'COOPERATIVE'|'UNCOOPERATIVE'|null $Cooperativeness
 */
class SyntheticCustomerPersona extends Shape
{
    /**
     * @param array{
     *     Name?: string|null,
     *     CommunicationStyle?: 'STANDARD'|'VERBOSE'|'CONCISE'|'TERSE'|null,
     *     Language?: string|null,
     *     Voice?: string|null,
     *     VoiceEngine?: 'STANDARD'|'NEURAL'|'GENERATIVE'|null,
     *     DomainKnowledge?: string|null,
     *     EmotionalState?: 'NEUTRAL'|'FRUSTRATED'|'ANGRY'|'ANXIOUS'|'HAPPY'|'CONFUSED'|null,
     *     Cooperativeness?: 'NEUTRAL'|'COOPERATIVE'|'UNCOOPERATIVE'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
