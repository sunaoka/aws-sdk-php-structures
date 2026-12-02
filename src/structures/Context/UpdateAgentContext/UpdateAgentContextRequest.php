<?php

namespace Sunaoka\Aws\Structures\Context\UpdateAgentContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property string|null $name
 * @property string|null $description
 * @property list<Shapes\ConnectionMapping>|null $connectionMappings
 * @property Shapes\TraceAnalysisConfig|null $traceAnalysisConfig
 * @property Shapes\WorkforceSignInConfig|null $workforceSignInConfig
 * @property Shapes\EntityResolutionConfig|null $entityResolutionConfig
 * @property list<Shapes\TrustedIdentitySource>|null $trustedIdentitySources
 */
class UpdateAgentContextRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     name?: string|null,
     *     description?: string|null,
     *     connectionMappings?: list<Shapes\ConnectionMapping>|null,
     *     traceAnalysisConfig?: Shapes\TraceAnalysisConfig|null,
     *     workforceSignInConfig?: Shapes\WorkforceSignInConfig|null,
     *     entityResolutionConfig?: Shapes\EntityResolutionConfig|null,
     *     trustedIdentitySources?: list<Shapes\TrustedIdentitySource>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
