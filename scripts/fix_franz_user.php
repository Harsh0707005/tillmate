<?php

/**
 * Fix Franz Weathers cashier login (applekingsja tenant).
 * Usage: php scripts/fix_franz_user.php [--password=YourPass] [--preview-only]
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Employee;
use App\Models\landlord\Tenant;
use App\Models\Roles;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

$tenantId = 'applekingsja';
$employeeId = 4;
$userId = 3;
$loginUrl = 'https://applekingsja.usetillmate.com/login';

$password = null;
$previewOnly = false;
foreach ($argv ?? [] as $arg) {
    if (str_starts_with($arg, '--password=')) {
        $password = substr($arg, strlen('--password='));
    }
    if ($arg === '--preview-only') {
        $previewOnly = true;
    }
}

if (!$password) {
    $password = substr(str_replace(['+', '/', '='], '', base64_encode(random_bytes(12))), 0, 12) . 'Tm1!';
}

$tenant = Tenant::find($tenantId);
if (!$tenant) {
    fwrite(STDERR, "Tenant {$tenantId} not found\n");
    exit(1);
}

tenancy()->initialize($tenant);

$employee = Employee::find($employeeId);
if (!$employee || stripos($employee->name, 'Franz') === false) {
    fwrite(STDERR, "Employee id={$employeeId} (Franz) not found\n");
    exit(1);
}

$user = User::where('email', $employee->email)->where('is_deleted', false)->first();
if (!$user) {
    $user = User::create([
        'name' => $employee->name,
        'email' => $employee->email,
        'password' => bcrypt($password),
        'phone' => $employee->phone_number,
        'company_name' => $tenantId,
        'role_id' => 6,
        'is_active' => true,
        'is_deleted' => false,
        'onboarding_completed' => true,
    ]);
    echo "Created user id={$user->id}\n";
} else {
    $user->name = $employee->name;
    $user->password = bcrypt($password);
    $user->phone = $employee->phone_number;
    $user->role_id = 6;
    $user->is_active = true;
    $user->is_deleted = false;
    $user->onboarding_completed = true;
    $user->save();
    echo "Updated user id={$user->id}\n";
}

$employee->user_id = $user->id;
$employee->is_active = true;
$employee->save();
echo "Linked employee id={$employee->id} to user id={$user->id}\n";

$cashierRole = Roles::find(6);
if ($cashierRole) {
    $spatieRole = Role::firstOrCreate(
        ['name' => $cashierRole->name, 'guard_name' => $cashierRole->guard_name ?? 'web'],
        ['name' => $cashierRole->name, 'guard_name' => $cashierRole->guard_name ?? 'web']
    );

    foreach (['sales-add', 'today_sale', 'today_profit', 'pos_setting'] as $permName) {
        $permission = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        DB::table('role_has_permissions')->insertOrIgnore([
            'permission_id' => $permission->id,
            'role_id' => $spatieRole->id,
        ]);
        if (!$spatieRole->hasPermissionTo($permName)) {
            $spatieRole->givePermissionTo($permission);
        }
    }
    echo "Cashier role permissions synced (sales-add, etc.)\n";
}

$credentialsFile = __DIR__ . '/franz_credentials.txt';
file_put_contents($credentialsFile, implode("\n", [
    'Tillmate login — Franz Weathers',
    'URL: ' . $loginUrl,
    'Username: ' . $employee->name,
    'Email: ' . $employee->email,
    'Password: ' . $password,
    'Generated: ' . date('c'),
    '',
]));

echo "\n=== CREDENTIALS (save securely; also written to scripts/franz_credentials.txt) ===\n";
echo "URL: {$loginUrl}\n";
echo "Username: {$employee->name}\n";
echo "Email: {$employee->email}\n";
echo "Password: {$password}\n\n";

if ($previewOnly) {
    echo "Preview only — run send_franz_credentials_email.py to email.\n";
    exit(0);
}

echo "Run locally to send email:\n";
echo "  python3 scripts/send_franz_credentials_email.py --password " . escapeshellarg($password) . "\n";
