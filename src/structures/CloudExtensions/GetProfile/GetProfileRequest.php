<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetProfile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 */
class GetProfileRequest extends Request
{
    /**
     * @param array{identifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
