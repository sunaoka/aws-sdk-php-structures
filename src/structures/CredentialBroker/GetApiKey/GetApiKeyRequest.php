<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\GetApiKey;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderArn
 */
class GetApiKeyRequest extends Request
{
    /**
     * @param array{credentialProviderArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
