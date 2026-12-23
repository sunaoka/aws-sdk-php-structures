<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 * @property 'MATCHES_ANY'|'NOT_EXISTS' $Comparison
 * @property list<string>|null $Values
 * @property string|null $FilterKeyType
 */
class AnalyticsStringFilterCondition extends Shape
{
    /**
     * @param array{
     *     Key: string,
     *     Comparison: 'MATCHES_ANY'|'NOT_EXISTS',
     *     Values?: list<string>|null,
     *     FilterKeyType?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
