<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\GetDomainReplicaDefinition;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property string $Region
 */
class GetDomainReplicaDefinitionRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     Region: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
