<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateAppPaymentRegistration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $appId
 * @property 'ACTIVE'|'PENDING'|'FAILED' $status
 * @property string|null $paymentRegistrationId
 * @property 'ACTIVE'|'PENDING'|'FAILED'|null $paymentRegistrationStatus
 * @property 'ELIGIBLE'|'ONBOARDING_INCOMPLETE'|'IDENTITY_PENDING'|'REGISTRATION_FAILED'|null $additionalAppEligibility
 * @property string|null $legalName
 * @property DeveloperAddress|null $developerAddress
 * @property string|null $taxRegistrationNumber
 * @property 'INDIVIDUAL'|'REGISTERED_BUSINESS'|null $businessType
 * @property string|null $email
 * @property string|null $supportEmail
 * @property string|null $displayName
 * @property string|null $supportPhone
 * @property list<TaxRegistration>|null $taxRegistrations
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class AppPaymentRegistration extends Shape
{
    /**
     * @param array{
     *     appId: string,
     *     status: 'ACTIVE'|'PENDING'|'FAILED',
     *     paymentRegistrationId?: string|null,
     *     paymentRegistrationStatus?: 'ACTIVE'|'PENDING'|'FAILED'|null,
     *     additionalAppEligibility?: 'ELIGIBLE'|'ONBOARDING_INCOMPLETE'|'IDENTITY_PENDING'|'REGISTRATION_FAILED'|null,
     *     legalName?: string|null,
     *     developerAddress?: DeveloperAddress|null,
     *     taxRegistrationNumber?: string|null,
     *     businessType?: 'INDIVIDUAL'|'REGISTERED_BUSINESS'|null,
     *     email?: string|null,
     *     supportEmail?: string|null,
     *     displayName?: string|null,
     *     supportPhone?: string|null,
     *     taxRegistrations?: list<TaxRegistration>|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
