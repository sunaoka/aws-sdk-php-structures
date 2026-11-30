<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\DeleteCredentialProviderPool;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderPoolIdentifier
 */
class DeleteCredentialProviderPoolRequest extends Request
{
    /**
     * @param array{credentialProviderPoolIdentifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
