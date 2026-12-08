<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount;

class PartnerCentralAccountClient extends \Aws\PartnerCentralAccount\PartnerCentralAccountClient
{
    use AcceptConnectionInvitation\AcceptConnectionInvitationTrait;
    use AssociateAwsTrainingCertificationEmailDomain\AssociateAwsTrainingCertificationEmailDomainTrait;
    use AssociateBusinessPlan\AssociateBusinessPlanTrait;
    use CancelBusinessPlan\CancelBusinessPlanTrait;
    use CancelBusinessPlanSubmissionTask\CancelBusinessPlanSubmissionTaskTrait;
    use CancelConnection\CancelConnectionTrait;
    use CancelConnectionInvitation\CancelConnectionInvitationTrait;
    use CancelProfileUpdateTask\CancelProfileUpdateTaskTrait;
    use CreateBusinessPlan\CreateBusinessPlanTrait;
    use CreateBusinessPlanItem\CreateBusinessPlanItemTrait;
    use CreateConnectionInvitation\CreateConnectionInvitationTrait;
    use CreatePartner\CreatePartnerTrait;
    use DeleteBusinessPlanAttachment\DeleteBusinessPlanAttachmentTrait;
    use DeleteBusinessPlanItem\DeleteBusinessPlanItemTrait;
    use DisassociateAwsTrainingCertificationEmailDomain\DisassociateAwsTrainingCertificationEmailDomainTrait;
    use DisassociateBusinessPlan\DisassociateBusinessPlanTrait;
    use GetAllianceLeadContact\GetAllianceLeadContactTrait;
    use GetBusinessPlan\GetBusinessPlanTrait;
    use GetBusinessPlanAttachment\GetBusinessPlanAttachmentTrait;
    use GetBusinessPlanAttachmentImportTask\GetBusinessPlanAttachmentImportTaskTrait;
    use GetBusinessPlanItem\GetBusinessPlanItemTrait;
    use GetBusinessPlanItemSchema\GetBusinessPlanItemSchemaTrait;
    use GetBusinessPlanSettings\GetBusinessPlanSettingsTrait;
    use GetBusinessPlanSubmissionTask\GetBusinessPlanSubmissionTaskTrait;
    use GetConnection\GetConnectionTrait;
    use GetConnectionInvitation\GetConnectionInvitationTrait;
    use GetConnectionPreferences\GetConnectionPreferencesTrait;
    use GetPartner\GetPartnerTrait;
    use GetProfileUpdateTask\GetProfileUpdateTaskTrait;
    use GetProfileVisibility\GetProfileVisibilityTrait;
    use GetQualificationsAssociationDetails\GetQualificationsAssociationDetailsTrait;
    use GetQualificationsAssociationTask\GetQualificationsAssociationTaskTrait;
    use GetQualificationsDisassociationTask\GetQualificationsDisassociationTaskTrait;
    use GetVerification\GetVerificationTrait;
    use ListBusinessPlanAssociations\ListBusinessPlanAssociationsTrait;
    use ListBusinessPlanAttachmentImportTasks\ListBusinessPlanAttachmentImportTasksTrait;
    use ListBusinessPlanAttachments\ListBusinessPlanAttachmentsTrait;
    use ListBusinessPlanHistory\ListBusinessPlanHistoryTrait;
    use ListBusinessPlanItems\ListBusinessPlanItemsTrait;
    use ListBusinessPlanSubmissionTasks\ListBusinessPlanSubmissionTasksTrait;
    use ListBusinessPlans\ListBusinessPlansTrait;
    use ListConnectionInvitations\ListConnectionInvitationsTrait;
    use ListConnections\ListConnectionsTrait;
    use ListPartners\ListPartnersTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use PutAllianceLeadContact\PutAllianceLeadContactTrait;
    use PutBusinessPlanSettings\PutBusinessPlanSettingsTrait;
    use PutProfileVisibility\PutProfileVisibilityTrait;
    use RejectConnectionInvitation\RejectConnectionInvitationTrait;
    use SendEmailVerificationCode\SendEmailVerificationCodeTrait;
    use StartBusinessPlanAttachmentImportTask\StartBusinessPlanAttachmentImportTaskTrait;
    use StartBusinessPlanSubmissionTask\StartBusinessPlanSubmissionTaskTrait;
    use StartProfileUpdateTask\StartProfileUpdateTaskTrait;
    use StartQualificationsAssociationTask\StartQualificationsAssociationTaskTrait;
    use StartQualificationsDisassociationTask\StartQualificationsDisassociationTaskTrait;
    use StartVerification\StartVerificationTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateBusinessPlan\UpdateBusinessPlanTrait;
    use UpdateBusinessPlanItem\UpdateBusinessPlanItemTrait;
    use UpdateConnectionPreferences\UpdateConnectionPreferencesTrait;
}
