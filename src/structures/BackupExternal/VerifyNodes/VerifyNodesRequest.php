<?php

namespace Sunaoka\Aws\Structures\BackupExternal\VerifyNodes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property list<string> $NodeArns
 */
class VerifyNodesRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     NodeArns: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
