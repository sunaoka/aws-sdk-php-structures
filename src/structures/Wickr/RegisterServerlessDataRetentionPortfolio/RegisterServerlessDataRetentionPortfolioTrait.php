<?php

namespace Sunaoka\Aws\Structures\Wickr\RegisterServerlessDataRetentionPortfolio;

trait RegisterServerlessDataRetentionPortfolioTrait
{
    /**
     * @param RegisterServerlessDataRetentionPortfolioRequest $args
     * @return RegisterServerlessDataRetentionPortfolioResponse
     */
    public function registerServerlessDataRetentionPortfolio(RegisterServerlessDataRetentionPortfolioRequest $args)
    {
        $result = parent::registerServerlessDataRetentionPortfolio($args->toArray());
        return new RegisterServerlessDataRetentionPortfolioResponse($result->toArray());
    }
}
