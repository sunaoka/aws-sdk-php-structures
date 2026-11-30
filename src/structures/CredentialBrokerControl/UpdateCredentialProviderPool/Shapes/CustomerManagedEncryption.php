<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProviderPool\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $kmsKeyIdentifier
 */
class CustomerManagedEncryption extends Shape
{
    /**
     * @param array{kmsKeyIdentifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
