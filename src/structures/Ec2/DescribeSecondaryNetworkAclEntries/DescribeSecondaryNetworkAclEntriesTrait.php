<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondaryNetworkAclEntries;

trait DescribeSecondaryNetworkAclEntriesTrait
{
    /**
     * @param DescribeSecondaryNetworkAclEntriesRequest $args
     * @return DescribeSecondaryNetworkAclEntriesResponse
     */
    public function describeSecondaryNetworkAclEntries(DescribeSecondaryNetworkAclEntriesRequest $args)
    {
        $result = parent::describeSecondaryNetworkAclEntries($args->toArray());
        return new DescribeSecondaryNetworkAclEntriesResponse($result->toArray());
    }
}
