<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\GetCredentialProviderPool;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderPoolIdentifier
 */
class GetCredentialProviderPoolRequest extends Request
{
    /**
     * @param array{credentialProviderPoolIdentifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
