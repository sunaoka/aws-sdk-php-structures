<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupAutomatedBackups;

trait DescribeDBClusterGroupAutomatedBackupsTrait
{
    /**
     * @param DescribeDBClusterGroupAutomatedBackupsRequest $args
     * @return DescribeDBClusterGroupAutomatedBackupsResponse
     */
    public function describeDBClusterGroupAutomatedBackups(DescribeDBClusterGroupAutomatedBackupsRequest $args)
    {
        $result = parent::describeDBClusterGroupAutomatedBackups($args->toArray());
        return new DescribeDBClusterGroupAutomatedBackupsResponse($result->toArray());
    }
}
