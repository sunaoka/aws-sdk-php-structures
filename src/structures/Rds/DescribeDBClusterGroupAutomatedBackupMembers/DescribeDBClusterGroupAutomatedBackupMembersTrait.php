<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupAutomatedBackupMembers;

trait DescribeDBClusterGroupAutomatedBackupMembersTrait
{
    /**
     * @param DescribeDBClusterGroupAutomatedBackupMembersRequest $args
     * @return DescribeDBClusterGroupAutomatedBackupMembersResponse
     */
    public function describeDBClusterGroupAutomatedBackupMembers(DescribeDBClusterGroupAutomatedBackupMembersRequest $args)
    {
        $result = parent::describeDBClusterGroupAutomatedBackupMembers($args->toArray());
        return new DescribeDBClusterGroupAutomatedBackupMembersResponse($result->toArray());
    }
}
