<?php

namespace Sunaoka\Aws\Structures\ConnectContactLens\ListRealtimeContactAnalysisSegments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string> $MatchedCategories
 * @property array<string, CategoryDetails> $MatchedDetails
 * @property 'AUTOMATED_INTERACTION'|'AGENT_INTERACTION'|'AFTER_CONTACT_WORK'|null $InteractionStage
 */
class Categories extends Shape
{
    /**
     * @param array{
     *     MatchedCategories: list<string>,
     *     MatchedDetails: array<string, CategoryDetails>,
     *     InteractionStage?: 'AUTOMATED_INTERACTION'|'AGENT_INTERACTION'|'AFTER_CONTACT_WORK'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
