<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CompleteResourceTokenAuth;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\UserIdentifier $userIdentifier
 * @property string $sessionUri
 * @property string|null $completionCode
 */
class CompleteResourceTokenAuthRequest extends Request
{
    /**
     * @param array{
     *     userIdentifier: Shapes\UserIdentifier,
     *     sessionUri: string,
     *     completionCode?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
