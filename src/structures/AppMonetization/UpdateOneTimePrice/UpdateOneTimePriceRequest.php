<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateOneTimePrice;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $oneTimePriceId
 * @property Shapes\OneTimePriceDefinition $definition
 * @property string|null $clientToken
 */
class UpdateOneTimePriceRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     oneTimePriceId: string,
     *     definition: Shapes\OneTimePriceDefinition,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
