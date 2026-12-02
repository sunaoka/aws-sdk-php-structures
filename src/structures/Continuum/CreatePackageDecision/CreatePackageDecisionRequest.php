<?php

namespace Sunaoka\Aws\Structures\Continuum\CreatePackageDecision;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $purl
 * @property string|null $clientToken
 */
class CreatePackageDecisionRequest extends Request
{
    /**
     * @param array{
     *     purl: string,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
