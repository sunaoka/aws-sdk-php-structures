<?php

namespace Sunaoka\Aws\Structures\S3Tables\PutStorageLensConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $storageLensId
 * @property Shapes\StorageLensConfiguration $storageLensConfiguration
 * @property array<string, string>|null $tags
 */
class PutStorageLensConfigurationRequest extends Request
{
    /**
     * @param array{
     *     storageLensId: string,
     *     storageLensConfiguration: Shapes\StorageLensConfiguration,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
