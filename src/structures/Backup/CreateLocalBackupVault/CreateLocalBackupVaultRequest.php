<?php

namespace Sunaoka\Aws\Structures\Backup\CreateLocalBackupVault;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property string $BackupVaultName
 * @property array<string, string>|null $BackupVaultTags
 * @property string $EncryptionKeyArn
 * @property string|null $CreatorRequestId
 */
class CreateLocalBackupVaultRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     BackupVaultName: string,
     *     BackupVaultTags?: array<string, string>|null,
     *     EncryptionKeyArn: string,
     *     CreatorRequestId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
