<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanAssociations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 * @property string|null $PlanIdentifier
 * @property string|null $AssociationResourceIdentifier
 */
class ListBusinessPlanAssociationsRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null,
     *     PlanIdentifier?: string|null,
     *     AssociationResourceIdentifier?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
