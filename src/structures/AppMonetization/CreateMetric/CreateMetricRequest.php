<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateMetric;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $name
 * @property string $description
 * @property string $eventType
 * @property string $unitName
 * @property Shapes\MetricDefinition $definition
 * @property string|null $clientToken
 * @property array<string, string>|null $tags
 */
class CreateMetricRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     name: string,
     *     description: string,
     *     eventType: string,
     *     unitName: string,
     *     definition: Shapes\MetricDefinition,
     *     clientToken?: string|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
