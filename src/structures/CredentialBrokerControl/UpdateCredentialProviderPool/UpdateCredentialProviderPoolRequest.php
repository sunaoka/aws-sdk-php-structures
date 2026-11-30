<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProviderPool;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderPoolIdentifier
 * @property string|null $name
 * @property Shapes\EncryptionConfiguration|null $encryptionConfiguration
 * @property Shapes\IdentityCenterUpdate|null $identityCenterUpdate
 */
class UpdateCredentialProviderPoolRequest extends Request
{
    /**
     * @param array{
     *     credentialProviderPoolIdentifier: string,
     *     name?: string|null,
     *     encryptionConfiguration?: Shapes\EncryptionConfiguration|null,
     *     identityCenterUpdate?: Shapes\IdentityCenterUpdate|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
