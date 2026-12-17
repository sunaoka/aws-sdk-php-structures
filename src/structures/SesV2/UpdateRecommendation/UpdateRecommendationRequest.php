<?php

namespace Sunaoka\Aws\Structures\SesV2\UpdateRecommendation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $RecommendationId
 * @property 'ACCEPTED'|'REJECTED'|'REVERTED'|null $Status
 */
class UpdateRecommendationRequest extends Request
{
    /**
     * @param array{
     *     RecommendationId: string,
     *     Status?: 'ACCEPTED'|'REJECTED'|'REVERTED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
