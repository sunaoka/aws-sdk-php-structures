<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\SynchronizeGatewayTargets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $audiences
 * @property 'RS256'|'ES384'|null $signingAlgorithm
 */
class SvidCredentialProvider extends Shape
{
    /**
     * @param array{
     *     audiences?: list<string>|null,
     *     signingAlgorithm?: 'RS256'|'ES384'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
