<?php

namespace Sunaoka\Aws\Structures\S3Tables\GetStorageLensConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $storageLensId
 */
class GetStorageLensConfigurationRequest extends Request
{
    /**
     * @param array{storageLensId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
