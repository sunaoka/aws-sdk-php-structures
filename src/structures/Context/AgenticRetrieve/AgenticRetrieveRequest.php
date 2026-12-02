<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieve;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property list<Shapes\Message> $messages
 * @property string|null $sessionId
 * @property Shapes\AnalysisConfiguration|null $analysisConfiguration
 * @property Shapes\RetrievalConfiguration|null $retrievalConfiguration
 */
class AgenticRetrieveRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     messages: list<Shapes\Message>,
     *     sessionId?: string|null,
     *     analysisConfiguration?: Shapes\AnalysisConfiguration|null,
     *     retrievalConfiguration?: Shapes\RetrievalConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
