<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CustomerManagedEncryption|null $customerManaged
 * @property Unit|null $inheritFromPool
 */
class ProviderEncryptionConfiguration extends Shape
{
    /**
     * @param array{
     *     customerManaged?: CustomerManagedEncryption|null,
     *     inheritFromPool?: Unit|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
