<?php

namespace Sunaoka\Aws\Structures\CODA\UpdateLinkedAccount;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $LinkedAccountArn
 * @property string|null $DisplayName
 */
class UpdateLinkedAccountRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     LinkedAccountArn: string,
     *     DisplayName?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
