<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $SharePath
 * @property 'NFS_3'|'NFS_4_1'|'SMB' $Protocol
 */
class ResourceProviderConfigurationForNasShare extends Shape
{
    /**
     * @param array{
     *     SharePath: string,
     *     Protocol: 'NFS_3'|'NFS_4_1'|'SMB'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
