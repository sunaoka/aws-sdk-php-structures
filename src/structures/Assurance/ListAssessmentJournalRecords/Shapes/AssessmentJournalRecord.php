<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessmentJournalRecords\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $recordId
 * @property 'phase_start'|'narrative'|'thinking'|'tool_start'|'tool_result'|'executed_scan_plan'|'error'|null $recordType
 * @property 'gathering_context'|'evaluating'|'auditor'|'finalising'|'needs_input'|'failed'|null $phase
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property string|null $content
 * @property string|null $invocationId
 */
class AssessmentJournalRecord extends Shape
{
    /**
     * @param array{
     *     recordId: string,
     *     recordType?: 'phase_start'|'narrative'|'thinking'|'tool_start'|'tool_result'|'executed_scan_plan'|'error'|null,
     *     phase?: 'gathering_context'|'evaluating'|'auditor'|'finalising'|'needs_input'|'failed'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     content?: string|null,
     *     invocationId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
