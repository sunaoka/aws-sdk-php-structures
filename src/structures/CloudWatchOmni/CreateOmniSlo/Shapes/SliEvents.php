<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AlertRuleQuery|null $bad
 * @property AlertRuleQuery|null $good
 * @property AlertRuleQuery $total
 */
class SliEvents extends Shape
{
    /**
     * @param array{
     *     bad?: AlertRuleQuery|null,
     *     good?: AlertRuleQuery|null,
     *     total: AlertRuleQuery
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
