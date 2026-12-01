<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\StartAuthorizationFlow;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'GITHUB'|'GITLAB' $Provider
 * @property string $RedirectUrl
 */
class StartAuthorizationFlowRequest extends Request
{
    /**
     * @param array{
     *     Provider: 'GITHUB'|'GITLAB',
     *     RedirectUrl: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
