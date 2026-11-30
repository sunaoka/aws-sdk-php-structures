<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string|null $name
 * @property string|null $description
 * @property string|null $identifier
 * @property 'sandbox'|'live'|null $scope
 * @property Shapes\CostTrackingConfiguration|null $costTracking
 */
class UpdateAppRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     name?: string|null,
     *     description?: string|null,
     *     identifier?: string|null,
     *     scope?: 'sandbox'|'live'|null,
     *     costTracking?: Shapes\CostTrackingConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
