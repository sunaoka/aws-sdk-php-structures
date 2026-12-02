<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreatePolicyEngine;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $name
 * @property string|null $description
 * @property string|null $clientToken
 * @property string|null $encryptionKeyArn
 * @property array<string, string>|null $tags
 * @property array<string, Shapes\CreatePolicyInformationProviderConfiguration>|null $policyInformationProviderConfiguration
 */
class CreatePolicyEngineRequest extends Request
{
    /**
     * @param array{
     *     name: string,
     *     description?: string|null,
     *     clientToken?: string|null,
     *     encryptionKeyArn?: string|null,
     *     tags?: array<string, string>|null,
     *     policyInformationProviderConfiguration?: array<string, Shapes\CreatePolicyInformationProviderConfiguration>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
