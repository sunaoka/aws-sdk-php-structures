<?php

namespace Sunaoka\Aws\Structures\Continuum\GetPackageDecision;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $decisionId
 */
class GetPackageDecisionRequest extends Request
{
    /**
     * @param array{decisionId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
