<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterToPointInTime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DataGroupIdentifier
 * @property array<string, string>|null $AdditionalEncryptionContext
 * @property string|null $KmsKeyId
 */
class DataGroupRestoreConfiguration extends Shape
{
    /**
     * @param array{
     *     DataGroupIdentifier: string,
     *     AdditionalEncryptionContext?: array<string, string>|null,
     *     KmsKeyId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
