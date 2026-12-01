<?php

namespace Sunaoka\Aws\Structures\BedrockAgent\UpdateKnowledgeBase\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $identityStoreArn
 * @property string|null $identityProviderArn
 */
class TrustedIdentitySource extends Shape
{
    /**
     * @param array{
     *     identityStoreArn?: string|null,
     *     identityProviderArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
