<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetLeaderboard;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 */
class GetLeaderboardRequest extends Request
{
    /**
     * @param array{Arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
