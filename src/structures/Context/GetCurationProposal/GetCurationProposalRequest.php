<?php

namespace Sunaoka\Aws\Structures\Context\GetCurationProposal;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property string $curationProposalId
 */
class GetCurationProposalRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     curationProposalId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
