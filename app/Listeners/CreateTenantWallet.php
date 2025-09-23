<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\landlord\Wallet;
use Stancl\Tenancy\Events\TenantCreated;

class CreateTenantWallet
{
    public function handle(TenantCreated $event): void
    {
        $tenantId = $event->tenant->id;

        // Ensure a wallet exists for this tenant in the landlord DB
        Wallet::firstOrCreate([
            'tenant_id' => $tenantId,
        ], [
            // DB defaults handle balance=0 and currency='USD'
        ]);
    }
}


