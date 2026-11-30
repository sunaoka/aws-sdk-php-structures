<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $name
 * @property string|null $description
 * @property string|null $clientToken
 * @property array<string, string>|null $tags
 * @property Shapes\CostTrackingConfiguration|null $costTracking
 */
class CreateAppRequest extends Request
{
    /**
     * @param array{
     *     name: string,
     *     description?: string|null,
     *     clientToken?: string|null,
     *     tags?: array<string, string>|null,
     *     costTracking?: Shapes\CostTrackingConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
