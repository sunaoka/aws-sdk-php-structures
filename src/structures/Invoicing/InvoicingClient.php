<?php

namespace Sunaoka\Aws\Structures\Invoicing;

class InvoicingClient extends \Aws\Invoicing\InvoicingClient
{
    use BatchGetInvoiceProfile\BatchGetInvoiceProfileTrait;
    use CreateInvoiceUnit\CreateInvoiceUnitTrait;
    use CreateProcurementPortalPreference\CreateProcurementPortalPreferenceTrait;
    use DeleteInvoiceUnit\DeleteInvoiceUnitTrait;
    use DeleteProcurementPortalPreference\DeleteProcurementPortalPreferenceTrait;
    use GetEinvoiceDocument\GetEinvoiceDocumentTrait;
    use GetInvoicePDF\GetInvoicePDFTrait;
    use GetInvoiceUnit\GetInvoiceUnitTrait;
    use GetProcurementPortalPreference\GetProcurementPortalPreferenceTrait;
    use ListInvoiceSummaries\ListInvoiceSummariesTrait;
    use ListInvoiceUnits\ListInvoiceUnitsTrait;
    use ListProcurementPortalPreferences\ListProcurementPortalPreferencesTrait;
    use ListProcurementPortalSuppliers\ListProcurementPortalSuppliersTrait;
    use ListProcurementPortals\ListProcurementPortalsTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use PutProcurementPortalPreference\PutProcurementPortalPreferenceTrait;
    use SendProcurementPortalValidation\SendProcurementPortalValidationTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateInvoiceUnit\UpdateInvoiceUnitTrait;
    use UpdateProcurementPortalPreferenceStatus\UpdateProcurementPortalPreferenceStatusTrait;
    use VerifyProcurementPortalValidation\VerifyProcurementPortalValidationTrait;
}
