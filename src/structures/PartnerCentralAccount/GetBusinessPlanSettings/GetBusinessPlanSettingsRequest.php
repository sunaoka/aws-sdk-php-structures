<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanSettings;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 */
class GetBusinessPlanSettingsRequest extends Request
{
    /**
     * @param array{Catalog: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
