<?php

namespace Sunaoka\Aws\Structures\Context\RejectCurationProposal;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $curationProposalId
 * @property string $agentContextId
 * @property string $revisionId
 * @property string|null $clientToken
 */
class RejectCurationProposalRequest extends Request
{
    /**
     * @param array{
     *     curationProposalId: string,
     *     agentContextId: string,
     *     revisionId: string,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
