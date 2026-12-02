<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PolicyInformationProviderApiKeyCredentialProvider|null $apiKey
 * @property PolicyInformationProviderIamCredentials|null $iam
 */
class PolicyInformationProviderCredentialProvider extends Shape
{
    /**
     * @param array{
     *     apiKey?: PolicyInformationProviderApiKeyCredentialProvider|null,
     *     iam?: PolicyInformationProviderIamCredentials|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
