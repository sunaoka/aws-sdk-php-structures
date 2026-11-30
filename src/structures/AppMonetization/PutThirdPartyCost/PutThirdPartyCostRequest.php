<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutThirdPartyCost;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string|null $costId
 * @property string $label
 * @property string $amount
 * @property 'MONTHLY'|null $frequency
 * @property 'USD'|null $currency
 * @property string|null $description
 * @property string|null $effectiveFrom
 * @property string|null $effectiveTo
 * @property string|null $clientToken
 */
class PutThirdPartyCostRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     costId?: string|null,
     *     label: string,
     *     amount: string,
     *     frequency?: 'MONTHLY'|null,
     *     currency?: 'USD'|null,
     *     description?: string|null,
     *     effectiveFrom?: string|null,
     *     effectiveTo?: string|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
