<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProviderPool;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $credentialProviderPoolArn
 * @property string $credentialProviderPoolId
 * @property string $name
 * @property 'CREATING'|'UPDATING'|'DELETING'|'READY'|'FAILED' $status
 * @property Shapes\EncryptionConfiguration|null $encryptionConfiguration
 * @property Shapes\IdentityCenterConfiguration|null $identityCenterConfiguration
 * @property string|null $identityCenterApplicationArn
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class CreateCredentialProviderPoolResponse extends Response
{
}
