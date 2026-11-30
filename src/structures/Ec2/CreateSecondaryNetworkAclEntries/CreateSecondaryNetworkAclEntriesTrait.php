<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateSecondaryNetworkAclEntries;

trait CreateSecondaryNetworkAclEntriesTrait
{
    /**
     * @param CreateSecondaryNetworkAclEntriesRequest $args
     * @return CreateSecondaryNetworkAclEntriesResponse
     */
    public function createSecondaryNetworkAclEntries(CreateSecondaryNetworkAclEntriesRequest $args)
    {
        $result = parent::createSecondaryNetworkAclEntries($args->toArray());
        return new CreateSecondaryNetworkAclEntriesResponse($result->toArray());
    }
}
