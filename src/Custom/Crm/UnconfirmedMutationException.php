<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Custom\Crm;

/** A transport failure cannot establish whether the server committed the effect. */
final class UnconfirmedMutationException extends \RuntimeException
{
    public readonly string $outcome;

    public function __construct(
        public readonly string $operationId,
        public readonly string $idempotencyKey,
        #[\SensitiveParameter] \Throwable $previous,
    ) {
        $this->outcome = 'unconfirmed';
        // Keep the public constructor and recovery identity, but never retain
        // Guzzle's request, Authorization, body or private transport message.
        parent::__construct('CRM mutation outcome is unconfirmed. Reconcile with the original idempotency key before any new intent.');
    }
}
