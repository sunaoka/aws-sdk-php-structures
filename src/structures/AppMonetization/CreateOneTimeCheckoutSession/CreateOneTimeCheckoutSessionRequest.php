<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateOneTimeCheckoutSession;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $userId
 * @property list<Shapes\CheckoutItem> $items
 * @property string $returnUrl
 * @property string|null $clientToken
 * @property 'sandbox'|'live' $scope
 */
class CreateOneTimeCheckoutSessionRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     items: list<Shapes\CheckoutItem>,
     *     returnUrl: string,
     *     clientToken?: string|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
