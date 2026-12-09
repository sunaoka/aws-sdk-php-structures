<?php

namespace Sunaoka\Aws\Structures\ConnectContactLens\ListRealtimeContactAnalysisSegments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $ParticipantId
 * @property string $ParticipantRole
 * @property string $Content
 * @property int<0, max> $BeginOffsetMillis
 * @property int<0, max> $EndOffsetMillis
 * @property 'POSITIVE'|'NEUTRAL'|'NEGATIVE'|null $Sentiment
 * @property list<IssueDetected>|null $IssuesDetected
 * @property string|null $LanguageCode
 * @property 'AUTOMATED_INTERACTION'|'AGENT_INTERACTION'|'AFTER_CONTACT_WORK'|null $InteractionStage
 * @property 'DTMF'|'VOICE'|null $InputType
 */
class Transcript extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     ParticipantId: string,
     *     ParticipantRole: string,
     *     Content: string,
     *     BeginOffsetMillis: int<0, max>,
     *     EndOffsetMillis: int<0, max>,
     *     Sentiment?: 'POSITIVE'|'NEUTRAL'|'NEGATIVE'|null,
     *     IssuesDetected?: list<IssueDetected>|null,
     *     LanguageCode?: string|null,
     *     InteractionStage?: 'AUTOMATED_INTERACTION'|'AGENT_INTERACTION'|'AFTER_CONTACT_WORK'|null,
     *     InputType?: 'DTMF'|'VOICE'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
