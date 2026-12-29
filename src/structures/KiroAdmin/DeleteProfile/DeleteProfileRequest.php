<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\DeleteProfile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $profileArn
 */
class DeleteProfileRequest extends Request
{
    /**
     * @param array{profileArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
