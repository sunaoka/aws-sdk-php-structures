<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreateOauth2CredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 3600> $refreshBeforeExpirySeconds
 */
class TokenRefreshConfigType extends Shape
{
    /**
     * @param array{refreshBeforeExpirySeconds: int<0, 3600>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
