<?php

use App\Actions\ChangeUserRole;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        ChangeUserRole::ensureSoleSuperAdmin();
    }

    public function down(): void
    {
        // Intentionally irreversible: role hierarchy must not regress.
    }
};
