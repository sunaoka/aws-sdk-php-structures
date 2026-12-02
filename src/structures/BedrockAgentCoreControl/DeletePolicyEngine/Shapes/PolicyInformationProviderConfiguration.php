<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\DeletePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PolicyInformationProviderCredentialProvider $credentialProvider
 * @property string $url
 * @property array<string, Document> $settings
 * @property array<string, PolicyInformationProviderCapability> $providerCapabilities
 */
class PolicyInformationProviderConfiguration extends Shape
{
    /**
     * @param array{
     *     credentialProvider: PolicyInformationProviderCredentialProvider,
     *     url: string,
     *     settings: array<string, Document>,
     *     providerCapabilities: array<string, PolicyInformationProviderCapability>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
