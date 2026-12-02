<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $arn
 */
class PolicyInformationProviderApiKeyCredentialProvider extends Shape
{
    /**
     * @param array{arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
