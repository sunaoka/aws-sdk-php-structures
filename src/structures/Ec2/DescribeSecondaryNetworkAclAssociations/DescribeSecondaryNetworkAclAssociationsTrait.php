<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondaryNetworkAclAssociations;

trait DescribeSecondaryNetworkAclAssociationsTrait
{
    /**
     * @param DescribeSecondaryNetworkAclAssociationsRequest $args
     * @return DescribeSecondaryNetworkAclAssociationsResponse
     */
    public function describeSecondaryNetworkAclAssociations(DescribeSecondaryNetworkAclAssociationsRequest $args)
    {
        $result = parent::describeSecondaryNetworkAclAssociations($args->toArray());
        return new DescribeSecondaryNetworkAclAssociationsResponse($result->toArray());
    }
}
