<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\ListCredentialProviderPools\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $credentialProviderPoolArn
 * @property string $credentialProviderPoolId
 * @property string $name
 * @property 'CREATING'|'UPDATING'|'DELETING'|'READY'|'FAILED' $status
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class CredentialProviderPoolSummary extends Shape
{
    /**
     * @param array{
     *     credentialProviderPoolArn: string,
     *     credentialProviderPoolId: string,
     *     name: string,
     *     status: 'CREATING'|'UPDATING'|'DELETING'|'READY'|'FAILED',
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
