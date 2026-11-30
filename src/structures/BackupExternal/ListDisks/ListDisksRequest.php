<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListDisks;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property string $NodeArn
 * @property int|null $MaxResults
 * @property string|null $NextToken
 */
class ListDisksRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     NodeArn: string,
     *     MaxResults?: int|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
