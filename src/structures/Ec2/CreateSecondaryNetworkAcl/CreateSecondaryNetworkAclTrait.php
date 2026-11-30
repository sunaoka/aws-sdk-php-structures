<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateSecondaryNetworkAcl;

trait CreateSecondaryNetworkAclTrait
{
    /**
     * @param CreateSecondaryNetworkAclRequest $args
     * @return CreateSecondaryNetworkAclResponse
     */
    public function createSecondaryNetworkAcl(CreateSecondaryNetworkAclRequest $args)
    {
        $result = parent::createSecondaryNetworkAcl($args->toArray());
        return new CreateSecondaryNetworkAclResponse($result->toArray());
    }
}
