<?php

namespace Sunaoka\Aws\Structures\Context\CreateAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AWS_OWNED'|'CUSTOMER_MANAGED' $encryptionMode
 * @property string|null $keyArn
 */
class EncryptionConfig extends Shape
{
    /**
     * @param array{
     *     encryptionMode: 'AWS_OWNED'|'CUSTOMER_MANAGED',
     *     keyArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
