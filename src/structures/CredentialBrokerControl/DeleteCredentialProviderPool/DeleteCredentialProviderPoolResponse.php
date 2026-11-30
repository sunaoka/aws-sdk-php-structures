<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\DeleteCredentialProviderPool;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $credentialProviderPoolArn
 * @property string $credentialProviderPoolId
 * @property 'CREATING'|'UPDATING'|'DELETING'|'READY'|'FAILED' $status
 */
class DeleteCredentialProviderPoolResponse extends Response
{
}
