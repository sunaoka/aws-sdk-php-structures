<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\DeleteCredentialProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderPoolIdentifier
 * @property string $credentialProviderIdentifier
 */
class DeleteCredentialProviderRequest extends Request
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
