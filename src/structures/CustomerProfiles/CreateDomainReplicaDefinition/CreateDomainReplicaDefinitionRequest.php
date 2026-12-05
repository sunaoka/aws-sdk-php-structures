<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\CreateDomainReplicaDefinition;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property string $Region
 * @property string $KmsKey
 * @property string|null $DeadLetterQueueUrl
 */
class CreateDomainReplicaDefinitionRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     Region: string,
     *     KmsKey: string,
     *     DeadLetterQueueUrl?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
