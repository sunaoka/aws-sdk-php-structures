<?php

namespace Sunaoka\Aws\Structures\SageMaker\DeleteLeaderboard;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 */
class DeleteLeaderboardRequest extends Request
{
    /**
     * @param array{Arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
