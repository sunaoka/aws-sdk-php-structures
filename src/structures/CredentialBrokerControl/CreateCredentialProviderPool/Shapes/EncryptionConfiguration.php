<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProviderPool\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CustomerManagedEncryption|null $customerManaged
 * @property Unit|null $serviceManaged
 */
class EncryptionConfiguration extends Shape
{
    /**
     * @param array{
     *     customerManaged?: CustomerManagedEncryption|null,
     *     serviceManaged?: Unit|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
