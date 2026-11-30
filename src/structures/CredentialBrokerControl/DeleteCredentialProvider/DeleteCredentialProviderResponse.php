<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\DeleteCredentialProvider;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $credentialProviderArn
 * @property string $credentialProviderId
 * @property string $credentialProviderPoolId
 * @property 'OAUTH'|'API_KEY' $providerType
 * @property 'CREATING'|'UPDATING'|'DELETING'|'READY'|'FAILED' $status
 */
class DeleteCredentialProviderResponse extends Response
{
}
