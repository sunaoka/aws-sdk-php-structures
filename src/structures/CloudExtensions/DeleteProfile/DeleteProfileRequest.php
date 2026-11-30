<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\DeleteProfile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 */
class DeleteProfileRequest extends Request
{
    /**
     * @param array{identifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
