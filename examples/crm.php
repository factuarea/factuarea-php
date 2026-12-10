<?php

/** Sandbox CLI example. API keys stay in the server process environment. */
declare(strict_types=1);

use Factuarea\Sdk\Custom\Crm\CrmClient;
use Factuarea\Sdk\Custom\Crm\Model\CrmCreateLeadParameters;
use Factuarea\Sdk\Custom\Crm\Model\CrmCreateLeadRequest;
use Factuarea\Sdk\Custom\Crm\Model\CrmListLeadsParameters;
use Factuarea\Sdk\Custom\FactuareaClient;

if (! class_exists(CrmClient::class)) {
    // Checkout vendor, or the consumer vendor containing this installed package.
    foreach ([dirname(__DIR__).'/vendor/autoload.php', dirname(__DIR__, 3).'/autoload.php'] as $autoload) {
        if (is_file($autoload)) {
            require_once $autoload;
            break;
        }
    }
}

/**
 * The host supplies its configured client and a previously persisted create key.
 * Including this file does not read credentials or start an HTTP request.
 *
 * @return Generator<int, string>
 */
function runFactuareaCrmExample(CrmClient $crm, string $mode = 'list', ?string $originalKey = null): Generator
{
    if (! in_array($mode, ['list', 'create'], true)) {
        throw new InvalidArgumentException('Choose list or create.');
    }
    $create = null;
    if ($mode === 'create') {
        if ($originalKey === null || $originalKey === '') {
            throw new RuntimeException('Persist and configure CRM_ORIGINAL_IDEMPOTENCY_KEY for this intent.');
        }
        // Validate the original intent before the first HTTP request.
        $create = new CrmCreateLeadParameters(
            body: new CrmCreateLeadRequest(name: 'Sandbox SDK example'),
            idempotencyKey: $originalKey,
        );
    }

    // The credential binds company, actor and environment. Never send company_id.
    foreach ($crm->leads->crmListLeadsItems(new CrmListLeadsParameters(limit: 25), maxPages: 10) as $lead) {
        yield $lead->id;
    }
    if ($create !== null) {
        $result = $crm->leads->crmCreateLead($create);
        // A successful result can be a minimal confirmed receipt after access changes.
        yield $result->body->data->id;
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $key = getenv('FACTUAREA_API_KEY');
    if (! is_string($key) || ! str_starts_with($key, 'fact_test_')) {
        throw new RuntimeException('Configure a fact_test_ sandbox API key in the host environment.');
    }
    $crm = new CrmClient(FactuareaClient::create($key));
    $originalKey = getenv('CRM_ORIGINAL_IDEMPOTENCY_KEY');
    foreach (runFactuareaCrmExample($crm, $argv[1] ?? 'list', is_string($originalKey) ? $originalKey : null) as $id) {
        printf("%s\n", $id);
    }
}
