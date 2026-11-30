<?php

namespace Sunaoka\Aws\Structures\BackupExternal\StartResourceProviderMigration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 * @property string $DestinationApplianceArn
 */
class StartResourceProviderMigrationRequest extends Request
{
    /**
     * @param array{
     *     Arn: string,
     *     DestinationApplianceArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
