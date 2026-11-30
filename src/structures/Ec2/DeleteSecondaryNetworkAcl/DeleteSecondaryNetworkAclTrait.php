<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteSecondaryNetworkAcl;

trait DeleteSecondaryNetworkAclTrait
{
    /**
     * @param DeleteSecondaryNetworkAclRequest $args
     * @return DeleteSecondaryNetworkAclResponse
     */
    public function deleteSecondaryNetworkAcl(DeleteSecondaryNetworkAclRequest $args)
    {
        $result = parent::deleteSecondaryNetworkAcl($args->toArray());
        return new DeleteSecondaryNetworkAclResponse($result->toArray());
    }
}
