<?php

namespace Sunaoka\Aws\Structures\Context\CreateAgentContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string|null $name
 * @property string|null $description
 * @property list<Shapes\ConnectionMapping> $connectionMappings
 * @property Shapes\TraceAnalysisConfig|null $traceAnalysisConfig
 * @property Shapes\WorkforceSignInConfig|null $workforceSignInConfig
 * @property Shapes\EntityResolutionConfig|null $entityResolutionConfig
 * @property list<Shapes\TrustedIdentitySource>|null $trustedIdentitySources
 * @property array<string, string>|null $tags
 * @property list<string>|null $curationPolicyIds
 */
class CreateAgentContextRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     name?: string|null,
     *     description?: string|null,
     *     connectionMappings: list<Shapes\ConnectionMapping>,
     *     traceAnalysisConfig?: Shapes\TraceAnalysisConfig|null,
     *     workforceSignInConfig?: Shapes\WorkforceSignInConfig|null,
     *     entityResolutionConfig?: Shapes\EntityResolutionConfig|null,
     *     trustedIdentitySources?: list<Shapes\TrustedIdentitySource>|null,
     *     tags?: array<string, string>|null,
     *     curationPolicyIds?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
