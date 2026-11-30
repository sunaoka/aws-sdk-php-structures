<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\ListCredentialProviders\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $credentialProviderArn
 * @property string $credentialProviderId
 * @property string $credentialProviderPoolId
 * @property string $name
 * @property 'OAUTH'|'API_KEY' $providerType
 * @property 'CREATING'|'UPDATING'|'DELETING'|'READY'|'FAILED' $status
 * @property string|null $statusReason
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class CredentialProviderSummary extends Shape
{
    /**
     * @param array{
     *     credentialProviderArn: string,
     *     credentialProviderId: string,
     *     credentialProviderPoolId: string,
     *     name: string,
     *     providerType: 'OAUTH'|'API_KEY',
     *     status: 'CREATING'|'UPDATING'|'DELETING'|'READY'|'FAILED',
     *     statusReason?: string|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
