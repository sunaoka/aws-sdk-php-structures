<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanItemSchema;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 */
class GetBusinessPlanItemSchemaRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
