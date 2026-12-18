<?php
require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$laravel = $app;
$kernel = $laravel->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Environment: " . $laravel->environment() . "\n";
$db = \Illuminate\Support\Facades\DB::connection();
echo "Driver: " . $db->getDriverName() . "\n";
$cfg = \Illuminate\Support\Facades\Config::get('database.connections.mysql');
echo "DB: " . $cfg['database'] . "\n";

// Start transaction
\Illuminate\Support\Facades\DB::beginTransaction();

try {
    // 1. Create Municipality
    echo "\n1. Creating municipality...\n";
    $munId = \Illuminate\Support\Str::uuid();
    \Illuminate\Support\Facades\DB::table('municipalities')->insert([
        'id' => $munId,
        'code' => 'JMC',
        'name_en' => 'Janakpur Municipality',
        'name_ne' => 'जनकपुर नगरपालिका',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "   Created: ID=$munId\n";

    // 2. Create Organization Type
    echo "2. Creating organization type...\n";
    $orgTypeId = \Illuminate\Support\Str::uuid();
    \Illuminate\Support\Facades\DB::table('organization_types')->insert([
        'id' => $orgTypeId,
        'code' => 'MUN',
        'name_en' => 'Municipality',
        'name_ne' => 'नगरपालिका',
        'sort_order' => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "   Created: ID=$orgTypeId\n";

    // 3. Create Organization
    echo "3. Creating organization...\n";
    $orgId = \Illuminate\Support\Str::uuid();
    \Illuminate\Support\Facades\DB::table('organizations')->insert([
        'id' => $orgId,
        'municipality_id' => $munId,
        'organization_type_id' => $orgTypeId,
        'code' => 'JMC-OFF',
        'name_en' => 'Janakpur Municipality Office',
        'name_ne' => 'जनकपुर नगरपालिका कार्यालय',
        'description' => 'API verification test office',
        'status' => 'active',
        'established_on' => now()->format('Y-m-d'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "   Created: ID=$orgId\n";

    // 4. Create Ward
    echo "4. Creating ward...\n";
    $wardId = \Illuminate\Support\Str::uuid();
    \Illuminate\Support\Facades\DB::table('wards')->insert([
        'id' => $wardId,
        'municipality_id' => $munId,
        'ward_number' => 1,
        'code' => 'W01',
        'name_en' => 'Ward 1',
        'name_ne' => 'एक नं वार्ड',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "   Created: ID=$wardId\n";

    // 5. Create User with hashed password
    echo "5. Creating user...\n";
    $plainPassword = 'API-VERIFICATION-TEST-PASS';
    $hashedPassword = \Illuminate\Support\Facades\Hash::make($plainPassword);
    $userId = \Illuminate\Support\Str::uuid();
    // Insert user status first, then use its ID
    $statusId = \Illuminate\Support\Facades\DB::table('user_statuses')->insertGetId([
        'code' => 'active',
        'name_en' => 'Active',
        'name_ne' => 'सक्रिय',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $randToken = substr(base64_encode(random_bytes(16)), 1, 10);
    \Illuminate\Support\Facades\DB::table('users')->insert([
        'id' => $userId,
        'name' => 'API Verification Tester',
        'email' => 'api-verification-test@janakpur.local',
        'status_id' => $statusId,
        'password' => $hashedPassword,
        'remember_token' => $randToken,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "   Created: ID=$userId\n";
    echo "   Password hashed: " . (strlen($hashedPassword) > 60 ? "yes" : "no") . "\n";

    // 6. Assign role to user via model_has_roles
    echo "6. Assigning municipal-admin role...\n";
    $roleId = \Illuminate\Support\Str::uuid();
    \Illuminate\Support\Facades\DB::table('roles')->insert([
        'id' => $roleId,
        'name' => 'municipal-admin',
        'guard_name' => 'web',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    \Illuminate\Support\Facades\DB::table('model_has_roles')->insert([
        'role_id' => $roleId,
        'model_type' => 'App\Models\User',
        'model_id' => $userId,
    ]);
    echo "   Assigned role: municipal-admin (ID=$roleId)\n";

    // 7. Create property
    echo "7. Creating property...\n";
    $propId = \Illuminate\Support\Str::uuid();
    \Illuminate\Support\Facades\DB::table('properties')->insert([
        'id' => $propId,
        'municipality_id' => $munId,
        'organization_id' => $orgId,
        'ward_id' => $wardId,
        'reference_number' => 'API-VERIFICATION-TEST-' . substr((string)$propId, 0, 8),
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "   Created: ID=$propId, reference=API-VERIFICATION-TEST-...\n";
    echo "   Municipality: $munId, Organization: $orgId, Ward: $wardId\n";

    // Commit transaction
    \Illuminate\Support\Facades\DB::commit();
    echo "\n✅ ALL TEST DATA CREATED in transaction\n";

    // Define constants for later use
    define('TEST_MUNICIPALITY_ID', $munId);
    define('TEST_ORGANIZATION_ID', $orgId);
    define('TEST_WARD_ID', $wardId);
    define('TEST_USER_ID', $userId);
    define('TEST_PROPERTY_ID', $propId);
    define('TEST_PLAIN_PASSWORD', $plainPassword);

    // Verify records were created
    echo "\n--- Verification ---\n";
    foreach (['municipalities','organization_types','organizations','wards','users','roles','properties'] as $t) {
        $c = \Illuminate\Support\Facades\DB::table($t)->count();
        echo "  $t: $c records\n";
    }

} catch (\Exception $e) {
    \Illuminate\Support\Facades\DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "   Transaction rolled back.\n";
    exit(1);
}