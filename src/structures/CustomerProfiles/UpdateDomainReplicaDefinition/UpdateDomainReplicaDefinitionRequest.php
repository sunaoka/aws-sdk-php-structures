<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\UpdateDomainReplicaDefinition;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property string $Region
 * @property string $DeadLetterQueueUrl
 */
class UpdateDomainReplicaDefinitionRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     Region: string,
     *     DeadLetterQueueUrl: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
