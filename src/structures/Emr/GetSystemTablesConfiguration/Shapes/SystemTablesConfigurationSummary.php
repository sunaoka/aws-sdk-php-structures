<?php

namespace Sunaoka\Aws\Structures\Emr\GetSystemTablesConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EMR_EC2'|'EMR_SERVERLESS'|'EMR_EKS' $Platform
 * @property SystemTablesSelection $SystemTables
 * @property SystemTablesEncryptionConfiguration|null $EncryptionConfiguration
 * @property list<SystemTable> $Tables
 */
class SystemTablesConfigurationSummary extends Shape
{
    /**
     * @param array{
     *     Platform: 'EMR_EC2'|'EMR_SERVERLESS'|'EMR_EKS',
     *     SystemTables: SystemTablesSelection,
     *     EncryptionConfiguration?: SystemTablesEncryptionConfiguration|null,
     *     Tables: list<SystemTable>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
