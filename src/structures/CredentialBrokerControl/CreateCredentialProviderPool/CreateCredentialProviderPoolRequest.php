<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProviderPool;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $name
 * @property string|null $clientToken
 * @property Shapes\EncryptionConfiguration|null $encryptionConfiguration
 * @property Shapes\IdentityCenterConfiguration|null $identityCenterConfiguration
 * @property array<string, string>|null $tags
 */
class CreateCredentialProviderPoolRequest extends Request
{
    /**
     * @param array{
     *     name: string,
     *     clientToken?: string|null,
     *     encryptionConfiguration?: Shapes\EncryptionConfiguration|null,
     *     identityCenterConfiguration?: Shapes\IdentityCenterConfiguration|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
