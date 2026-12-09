<?php

namespace Sunaoka\Aws\Structures\Invoicing\GetEinvoiceDocument;

trait GetEinvoiceDocumentTrait
{
    /**
     * @param GetEinvoiceDocumentRequest $args
     * @return GetEinvoiceDocumentResponse
     */
    public function getEinvoiceDocument(GetEinvoiceDocumentRequest $args)
    {
        $result = parent::getEinvoiceDocument($args->toArray());
        return new GetEinvoiceDocumentResponse($result->toArray());
    }
}
