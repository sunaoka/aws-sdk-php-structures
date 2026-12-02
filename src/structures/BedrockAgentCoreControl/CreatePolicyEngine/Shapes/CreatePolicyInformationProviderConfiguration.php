<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreatePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PolicyInformationProviderCredentialProvider $credentialProvider
 * @property string|null $url
 */
class CreatePolicyInformationProviderConfiguration extends Shape
{
    /**
     * @param array{
     *     credentialProvider: PolicyInformationProviderCredentialProvider,
     *     url?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
