<?php

namespace Sunaoka\Aws\Structures\AppMonetization\DeleteOneTimePrice;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $oneTimePriceId
 * @property string|null $clientToken
 */
class DeleteOneTimePriceRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     oneTimePriceId: string,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
