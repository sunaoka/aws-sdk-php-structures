<?php

namespace Sunaoka\Aws\Structures\Account\DeleteMpaConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string|null $RequesterComment
 */
class DeleteMpaConfigurationRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     RequesterComment?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
