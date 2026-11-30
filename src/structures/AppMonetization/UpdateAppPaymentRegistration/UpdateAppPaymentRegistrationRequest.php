<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateAppPaymentRegistration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string|null $paymentRegistrationId
 * @property string|null $legalName
 * @property Shapes\DeveloperAddress|null $developerAddress
 * @property string|null $taxRegistrationNumber
 * @property string|null $email
 * @property string|null $supportEmail
 * @property string|null $displayName
 * @property string|null $supportPhone
 * @property string|resource|\Psr\Http\Message\StreamInterface|null $invoiceLogo
 * @property list<Shapes\TaxRegistration>|null $taxRegistrations
 * @property 'sandbox'|'live' $scope
 */
class UpdateAppPaymentRegistrationRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     paymentRegistrationId?: string|null,
     *     legalName?: string|null,
     *     developerAddress?: Shapes\DeveloperAddress|null,
     *     taxRegistrationNumber?: string|null,
     *     email?: string|null,
     *     supportEmail?: string|null,
     *     displayName?: string|null,
     *     supportPhone?: string|null,
     *     invoiceLogo?: string|resource|\Psr\Http\Message\StreamInterface|null,
     *     taxRegistrations?: list<Shapes\TaxRegistration>|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
