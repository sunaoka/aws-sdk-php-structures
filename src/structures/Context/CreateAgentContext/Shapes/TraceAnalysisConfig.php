<?php

namespace Sunaoka\Aws\Structures\Context\CreateAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $status
 * @property string|null $traceAnalysisRole
 * @property 'ENABLED'|'DISABLED'|null $includeContextAgentTraces
 */
class TraceAnalysisConfig extends Shape
{
    /**
     * @param array{
     *     status?: 'ENABLED'|'DISABLED'|null,
     *     traceAnalysisRole?: string|null,
     *     includeContextAgentTraces?: 'ENABLED'|'DISABLED'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
