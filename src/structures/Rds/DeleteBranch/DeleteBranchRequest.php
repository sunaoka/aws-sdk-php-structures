<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteBranch;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $BranchName
 * @property string $DBClusterIdentifier
 */
class DeleteBranchRequest extends Request
{
    /**
     * @param array{
     *     BranchName: string,
     *     DBClusterIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
