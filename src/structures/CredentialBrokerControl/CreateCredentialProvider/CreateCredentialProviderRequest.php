<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderPoolIdentifier
 * @property string $name
 * @property string|null $clientToken
 * @property Shapes\CredentialProviderConfigurationInput $providerConfigurationInput
 * @property array<string, string>|null $tags
 */
class CreateCredentialProviderRequest extends Request
{
    /**
     * @param array{
     *     credentialProviderPoolIdentifier: string,
     *     name: string,
     *     clientToken?: string|null,
     *     providerConfigurationInput: Shapes\CredentialProviderConfigurationInput,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
