<?php

namespace Sunaoka\Aws\Structures\Interconnect\GetPartnerAvailabilitySearch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $partnerId
 * @property string $partnerName
 * @property Address $canonicalAddress
 * @property list<string> $availableBandwidths
 * @property string $status
 * @property EstimatedInstallationTime|null $estimatedInstallationTime
 * @property list<string>|null $portTypes
 * @property double|null $sla
 * @property string|null $partnerPortal
 * @property string|null $moreInformationUri
 */
class PartnerAvailabilitySearchResult extends Shape
{
    /**
     * @param array{
     *     partnerId: string,
     *     partnerName: string,
     *     canonicalAddress: Address,
     *     availableBandwidths: list<string>,
     *     status: string,
     *     estimatedInstallationTime?: EstimatedInstallationTime|null,
     *     portTypes?: list<string>|null,
     *     sla?: double|null,
     *     partnerPortal?: string|null,
     *     moreInformationUri?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
