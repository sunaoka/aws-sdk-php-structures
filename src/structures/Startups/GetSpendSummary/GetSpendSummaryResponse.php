<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'USD' $currencyUnit
 * @property string $asOfDate
 * @property Shapes\SpendSummaryCredits $credits
 * @property Shapes\SpendSummaryCost $cost
 * @property Shapes\SpendSummaryForecast $forecast
 */
class GetSpendSummaryResponse extends Response
{
}
