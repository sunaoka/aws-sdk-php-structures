<?php

namespace Sunaoka\Aws\Structures\Invoicing\GetEinvoiceDocument;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $EinvoiceId
 * @property 'UBL_2_1'|'CXML_1_2' $DocumentFormat
 * @property string $Document
 */
class GetEinvoiceDocumentResponse extends Response
{
}
