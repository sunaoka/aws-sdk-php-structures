<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDataGroupRestoreWindows\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DataGroupIdentifier
 * @property string|null $DBClusterAutomatedBackupsArn
 * @property string|null $KmsKeyId
 * @property 'none'|'sse-kms'|'sse-rds'|null $StorageEncryptionType
 * @property array<string, string>|null $AdditionalEncryptionContext
 * @property RestoreWindow|null $RestoreWindow
 */
class DataGroupRestoreWindow extends Shape
{
    /**
     * @param array{
     *     DataGroupIdentifier?: string|null,
     *     DBClusterAutomatedBackupsArn?: string|null,
     *     KmsKeyId?: string|null,
     *     StorageEncryptionType?: 'none'|'sse-kms'|'sse-rds'|null,
     *     AdditionalEncryptionContext?: array<string, string>|null,
     *     RestoreWindow?: RestoreWindow|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
