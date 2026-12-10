
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addClearwaveAccess();
    }

    public function down(): void
    {
        $this->removeClearwaveAccess();
    }

    private function addClearwaveAccess(): void
    {
        Schema::table('users', function (Blueprint $userFields) {
            $userFields->boolean('can_manage_clearwave')
                       ->default(false);
        });
    }

    private function removeClearwaveAccess(): void
    {
        Schema::table('users', function (Blueprint $userFields) {
            $userFields->dropColumn('can_manage_clearwave');
        });
    }
};
