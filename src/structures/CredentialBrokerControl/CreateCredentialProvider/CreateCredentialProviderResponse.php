<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $credentialProviderArn
 * @property string $credentialProviderId
 * @property string $credentialProviderPoolId
 * @property string $name
 * @property 'OAUTH'|'API_KEY' $providerType
 * @property 'CREATING'|'UPDATING'|'DELETING'|'READY'|'FAILED' $status
 * @property Shapes\CredentialProviderConfigurationOutput|null $providerConfiguration
 * @property string|null $statusReason
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 * @property array<string, string>|null $tags
 */
class CreateCredentialProviderResponse extends Response
{
}
