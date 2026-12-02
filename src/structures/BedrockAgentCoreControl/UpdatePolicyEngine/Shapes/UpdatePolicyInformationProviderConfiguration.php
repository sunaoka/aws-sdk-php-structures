<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PolicyInformationProviderCredentialProvider|null $credentialProvider
 * @property UpdatedPolicyInformationProviderUrl|null $url
 */
class UpdatePolicyInformationProviderConfiguration extends Shape
{
    /**
     * @param array{
     *     credentialProvider?: PolicyInformationProviderCredentialProvider|null,
     *     url?: UpdatedPolicyInformationProviderUrl|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
