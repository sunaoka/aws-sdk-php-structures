<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Endpoint
 * @property int<1, max>|null $MaxConcurrentStreamsPerDatastore
 * @property double|null $MinFreeDatastoreSpaceForBackupPercentage
 * @property double|null $MinFreeDatastoreSpaceForBackupGB
 * @property int<1, max>|null $MaxConcurrentVmBackups
 */
class ResourceProviderConfigurationForVmwareVcenter extends Shape
{
    /**
     * @param array{
     *     Endpoint: string,
     *     MaxConcurrentStreamsPerDatastore?: int<1, max>|null,
     *     MinFreeDatastoreSpaceForBackupPercentage?: double|null,
     *     MinFreeDatastoreSpaceForBackupGB?: double|null,
     *     MaxConcurrentVmBackups?: int<1, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
