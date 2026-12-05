<?php

namespace Sunaoka\Aws\Structures\Wickr\RegisterServerlessDataRetentionPortfolio;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $networkId
 */
class RegisterServerlessDataRetentionPortfolioRequest extends Request
{
    /**
     * @param array{networkId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
