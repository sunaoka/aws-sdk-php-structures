<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteIdentityProviderConfig;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 */
class DeleteIdentityProviderConfigRequest extends Request
{
    /**
     * @param array{AppName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
