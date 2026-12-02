<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessmentJournalRecords;

trait ListAssessmentJournalRecordsTrait
{
    /**
     * @param ListAssessmentJournalRecordsRequest $args
     * @return ListAssessmentJournalRecordsResponse
     */
    public function listAssessmentJournalRecords(ListAssessmentJournalRecordsRequest $args)
    {
        $result = parent::listAssessmentJournalRecords($args->toArray());
        return new ListAssessmentJournalRecordsResponse($result->toArray());
    }
}
