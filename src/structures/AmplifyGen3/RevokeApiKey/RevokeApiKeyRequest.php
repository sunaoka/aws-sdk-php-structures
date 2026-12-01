<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\RevokeApiKey;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $BranchArn
 * @property string $ApiKeyId
 */
class RevokeApiKeyRequest extends Request
{
    /**
     * @param array{
     *     BranchArn: string,
     *     ApiKeyId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
