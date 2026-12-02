<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property list<Shapes\Message> $messages
 * @property string|null $sessionId
 * @property Shapes\AnalysisConfiguration|null $analysisConfiguration
 * @property Shapes\StreamRetrievalConfiguration|null $retrievalConfiguration
 */
class AgenticRetrieveStreamRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     messages: list<Shapes\Message>,
     *     sessionId?: string|null,
     *     analysisConfiguration?: Shapes\AnalysisConfiguration|null,
     *     retrievalConfiguration?: Shapes\StreamRetrievalConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
