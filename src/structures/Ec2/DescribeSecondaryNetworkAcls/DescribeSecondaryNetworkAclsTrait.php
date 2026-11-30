<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondaryNetworkAcls;

trait DescribeSecondaryNetworkAclsTrait
{
    /**
     * @param DescribeSecondaryNetworkAclsRequest $args
     * @return DescribeSecondaryNetworkAclsResponse
     */
    public function describeSecondaryNetworkAcls(DescribeSecondaryNetworkAclsRequest $args)
    {
        $result = parent::describeSecondaryNetworkAcls($args->toArray());
        return new DescribeSecondaryNetworkAclsResponse($result->toArray());
    }
}
