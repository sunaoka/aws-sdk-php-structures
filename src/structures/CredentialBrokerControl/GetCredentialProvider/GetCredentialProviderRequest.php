<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\GetCredentialProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderPoolIdentifier
 * @property string $credentialProviderIdentifier
 */
class GetCredentialProviderRequest extends Request
{
    /**
     * @param array{
     *     credentialProviderPoolIdentifier: string,
     *     credentialProviderIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
