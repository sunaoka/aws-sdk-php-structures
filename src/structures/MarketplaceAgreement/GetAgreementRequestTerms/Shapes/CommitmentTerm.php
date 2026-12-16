<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementRequestTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $type
 * @property string|null $id
 * @property string|null $totalAmount
 * @property string|null $currencyCode
 */
class CommitmentTerm extends Shape
{
    /**
     * @param array{
     *     type: string,
     *     id?: string|null,
     *     totalAmount?: string|null,
     *     currencyCode?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
