<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PublishDraft;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 */
class PublishDraftRequest extends Request
{
    /**
     * @param array{appId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
