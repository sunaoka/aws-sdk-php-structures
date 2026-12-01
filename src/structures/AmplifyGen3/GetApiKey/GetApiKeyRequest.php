<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApiKey;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $BranchArn
 * @property string $ApiKeyId
 */
class GetApiKeyRequest extends Request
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
