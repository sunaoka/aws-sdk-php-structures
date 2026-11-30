<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteSecondaryNetworkAclEntries;

trait DeleteSecondaryNetworkAclEntriesTrait
{
    /**
     * @param DeleteSecondaryNetworkAclEntriesRequest $args
     * @return DeleteSecondaryNetworkAclEntriesResponse
     */
    public function deleteSecondaryNetworkAclEntries(DeleteSecondaryNetworkAclEntriesRequest $args)
    {
        $result = parent::deleteSecondaryNetworkAclEntries($args->toArray());
        return new DeleteSecondaryNetworkAclEntriesResponse($result->toArray());
    }
}
