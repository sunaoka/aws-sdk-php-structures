<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateLeaderboard;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Name
 * @property 'CUSTOMER_MODEL' $Type
 * @property string|null $Description
 * @property list<Shapes\LeaderboardRequiredMetric>|null $RequiredMetrics
 * @property string|null $ClientToken
 * @property list<Shapes\Tag>|null $Tags
 */
class CreateLeaderboardRequest extends Request
{
    /**
     * @param array{
     *     Name: string,
     *     Type: 'CUSTOMER_MODEL',
     *     Description?: string|null,
     *     RequiredMetrics?: list<Shapes\LeaderboardRequiredMetric>|null,
     *     ClientToken?: string|null,
     *     Tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
