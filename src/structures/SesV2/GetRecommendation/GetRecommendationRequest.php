<?php

namespace Sunaoka\Aws\Structures\SesV2\GetRecommendation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $RecommendationId
 */
class GetRecommendationRequest extends Request
{
    /**
     * @param array{RecommendationId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
