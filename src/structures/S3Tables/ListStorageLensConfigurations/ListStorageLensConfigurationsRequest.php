<?php

namespace Sunaoka\Aws\Structures\S3Tables\ListStorageLensConfigurations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $nextToken
 */
class ListStorageLensConfigurationsRequest extends Request
{
    /**
     * @param array{nextToken?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
