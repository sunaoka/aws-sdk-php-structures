<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\PutBusinessPlanSettings;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property 'ENABLED'|'DISABLED'|null $AllowAwsEngagement
 * @property string|null $ClientToken
 */
class PutBusinessPlanSettingsRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     AllowAwsEngagement?: 'ENABLED'|'DISABLED'|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
