<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\CompleteOAuthSessionBinding;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $sessionUri
 */
class CompleteOAuthSessionBindingRequest extends Request
{
    /**
     * @param array{sessionUri: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
