<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteDBClusterGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterGroupIdentifier
 * @property bool|null $DeleteAutomatedBackups
 */
class DeleteDBClusterGroupRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier: string,
     *     DeleteAutomatedBackups?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
