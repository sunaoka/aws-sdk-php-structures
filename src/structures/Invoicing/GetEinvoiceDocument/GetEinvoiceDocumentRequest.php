<?php

namespace Sunaoka\Aws\Structures\Invoicing\GetEinvoiceDocument;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $EinvoiceId
 * @property 'UBL_2_1'|'CXML_1_2' $DocumentFormat
 */
class GetEinvoiceDocumentRequest extends Request
{
    /**
     * @param array{
     *     EinvoiceId: string,
     *     DocumentFormat: 'UBL_2_1'|'CXML_1_2'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
