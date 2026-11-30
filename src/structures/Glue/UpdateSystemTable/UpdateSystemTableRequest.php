<?php

namespace Sunaoka\Aws\Structures\Glue\UpdateSystemTable;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SystemTableType
 * @property string $Action
 * @property Shapes\SystemTableEncryptionConfiguration|null $EncryptionConfiguration
 * @property array<string, string>|null $AdditionalConfiguration
 */
class UpdateSystemTableRequest extends Request
{
    /**
     * @param array{
     *     SystemTableType: string,
     *     Action: string,
     *     EncryptionConfiguration?: Shapes\SystemTableEncryptionConfiguration|null,
     *     AdditionalConfiguration?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
