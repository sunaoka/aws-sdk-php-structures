<?php

namespace Sunaoka\Aws\Structures\BackupExternal\AssociateDisk;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property string $NodeArn
 * @property string $DiskIdentifier
 * @property 'DATA'|'METADATA' $DiskType
 */
class AssociateDiskRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     NodeArn: string,
     *     DiskIdentifier: string,
     *     DiskType: 'DATA'|'METADATA'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
