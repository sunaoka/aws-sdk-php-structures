<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutIntelligenceConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $integrationArn
 * @property 'LOW'|'MEDIUM'|'HIGH'|null $minimumSeverity
 */
class AutoInvestigationEntry extends Shape
{
    /**
     * @param array{
     *     integrationArn: string,
     *     minimumSeverity?: 'LOW'|'MEDIUM'|'HIGH'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
