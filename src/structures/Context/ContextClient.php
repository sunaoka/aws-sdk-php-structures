<?php

namespace Sunaoka\Aws\Structures\Context;

class ContextClient extends \Aws\Context\ContextClient
{
    use AcceptCurationProposal\AcceptCurationProposalTrait;
    use AgenticRetrieve\AgenticRetrieveTrait;
    use AgenticRetrieveStream\AgenticRetrieveStreamTrait;
    use AssociateCurationPolicy\AssociateCurationPolicyTrait;
    use CancelOntologyInduction\CancelOntologyInductionTrait;
    use CancelTask\CancelTaskTrait;
    use CreateAgentContext\CreateAgentContextTrait;
    use CreateChangeSet\CreateChangeSetTrait;
    use CreateConnection\CreateConnectionTrait;
    use CreateCurationPolicy\CreateCurationPolicyTrait;
    use CreateCurationPolicyVersion\CreateCurationPolicyVersionTrait;
    use CreateOntology\CreateOntologyTrait;
    use DeleteAgentContext\DeleteAgentContextTrait;
    use DeleteConnection\DeleteConnectionTrait;
    use DeleteCurationPolicy\DeleteCurationPolicyTrait;
    use DeleteOntology\DeleteOntologyTrait;
    use DeleteOntologyInduction\DeleteOntologyInductionTrait;
    use DeleteResourcePolicy\DeleteResourcePolicyTrait;
    use DisassociateCurationPolicy\DisassociateCurationPolicyTrait;
    use ExecuteSql\ExecuteSqlTrait;
    use GetAgentContext\GetAgentContextTrait;
    use GetChangeSet\GetChangeSetTrait;
    use GetConnection\GetConnectionTrait;
    use GetCurationPolicy\GetCurationPolicyTrait;
    use GetCurationProposal\GetCurationProposalTrait;
    use GetOntology\GetOntologyTrait;
    use GetOntologyInduction\GetOntologyInductionTrait;
    use GetResourcePolicy\GetResourcePolicyTrait;
    use GetTask\GetTaskTrait;
    use ListAgentContexts\ListAgentContextsTrait;
    use ListChangeSetOperations\ListChangeSetOperationsTrait;
    use ListChangeSets\ListChangeSetsTrait;
    use ListConnections\ListConnectionsTrait;
    use ListCurationPolicies\ListCurationPoliciesTrait;
    use ListCurationProposals\ListCurationProposalsTrait;
    use ListOntologies\ListOntologiesTrait;
    use ListOntologyInductions\ListOntologyInductionsTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use ListTasks\ListTasksTrait;
    use PutResourcePolicy\PutResourcePolicyTrait;
    use PutTrace\PutTraceTrait;
    use RejectCurationProposal\RejectCurationProposalTrait;
    use SearchAgentContext\SearchAgentContextTrait;
    use StartOntologyInduction\StartOntologyInductionTrait;
    use StartTask\StartTaskTrait;
    use TagResource\TagResourceTrait;
    use TraverseAgentContext\TraverseAgentContextTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateAgentContext\UpdateAgentContextTrait;
    use UpdateChangeSet\UpdateChangeSetTrait;
    use UpdateConnection\UpdateConnectionTrait;
    use UpdateCurationPolicy\UpdateCurationPolicyTrait;
}
