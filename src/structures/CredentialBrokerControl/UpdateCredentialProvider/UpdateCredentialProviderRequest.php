<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderPoolIdentifier
 * @property string $credentialProviderIdentifier
 * @property string|null $name
 * @property Shapes\CredentialProviderConfigurationInput|null $providerConfigurationInput
 */
class UpdateCredentialProviderRequest extends Request
{
    /**
     * @param array{
     *     credentialProviderPoolIdentifier: string,
     *     credentialProviderIdentifier: string,
     *     name?: string|null,
     *     providerConfigurationInput?: Shapes\CredentialProviderConfigurationInput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
