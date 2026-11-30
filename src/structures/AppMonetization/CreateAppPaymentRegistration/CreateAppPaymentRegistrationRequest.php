<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateAppPaymentRegistration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string|null $legalName
 * @property Shapes\DeveloperAddress|null $developerAddress
 * @property string|null $taxRegistrationNumber
 * @property 'INDIVIDUAL'|'REGISTERED_BUSINESS'|null $businessType
 * @property string|null $email
 * @property string|null $supportEmail
 * @property string|null $displayName
 * @property string|null $supportPhone
 * @property string|resource|\Psr\Http\Message\StreamInterface|null $invoiceLogo
 * @property list<Shapes\TaxRegistration>|null $taxRegistrations
 * @property string $returnUrl
 * @property string $refreshUrl
 * @property string|null $clientToken
 * @property 'sandbox'|'live' $scope
 */
class CreateAppPaymentRegistrationRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     legalName?: string|null,
     *     developerAddress?: Shapes\DeveloperAddress|null,
     *     taxRegistrationNumber?: string|null,
     *     businessType?: 'INDIVIDUAL'|'REGISTERED_BUSINESS'|null,
     *     email?: string|null,
     *     supportEmail?: string|null,
     *     displayName?: string|null,
     *     supportPhone?: string|null,
     *     invoiceLogo?: string|resource|\Psr\Http\Message\StreamInterface|null,
     *     taxRegistrations?: list<Shapes\TaxRegistration>|null,
     *     returnUrl: string,
     *     refreshUrl: string,
     *     clientToken?: string|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
