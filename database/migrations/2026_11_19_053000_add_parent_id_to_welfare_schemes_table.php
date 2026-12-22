<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('welfare_schemes', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->constrained('welfare_schemes')->nullOnDelete();
        });

        $tierIds = [];

        foreach (DB::table('welfare_schemes')->orderBy('id')->get() as $scheme) {
            $content = is_string($scheme->content)
                ? json_decode($scheme->content, true, 512, JSON_THROW_ON_ERROR)
                : (array) $scheme->content;
            $name = (string) ($content['en']['name'] ?? '');

            if (str_contains($name, 'Aswesuma') && $name !== 'Aswesuma') {
                $tierIds[] = $scheme->id;
            }
        }

        if ($tierIds === [] || DB::table('welfare_schemes')->where('slug', 'aswesuma')->exists()) {
            return;
        }

        $timestamp = now();
        $parentId = DB::table('welfare_schemes')->insertGetId([
            'slug' => 'aswesuma',
            'content' => json_encode([
                'en' => [
                    'name' => 'Aswesuma',
                    'badge' => 'Core Beneficiary',
                    'duration' => 'Depends on the tier',
                    'description' => 'Sri Lanka’s national social safety net for eligible households.',
                    'indicators' => ['Verified household eligibility'],
                ],
                'si' => [
                    'name' => 'අස්වැසුම',
                    'badge' => 'ප්‍රධාන ප්‍රතිලාභී',
                    'duration' => 'කාණ්ඩය අනුව',
                    'description' => 'සුදුසුකම් ලත් ගෘහස්ථයන් සඳහා ශ්‍රී ලංකාවේ ජාතික සමාජ ආරක්ෂණ වැඩසටහන.',
                    'indicators' => ['තහවුරු කළ ගෘහස්ථ සුදුසුකම'],
                ],
                'ta' => [
                    'name' => 'அஸ்வெசும',
                    'badge' => 'முக்கிய பயனாளர்',
                    'duration' => 'பிரிவின் அடிப்படையில்',
                    'description' => 'தகுதியான குடும்பங்களுக்கான இலங்கையின் தேசிய சமூகப் பாதுகாப்புத் திட்டம்.',
                    'indicators' => ['உறுதிப்படுத்தப்பட்ட குடும்பத் தகுதி'],
                ],
            ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            'monthly_allowance' => 0,
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        DB::table('welfare_schemes')->whereIn('id', $tierIds)->update([
            'parent_id' => $parentId,
            'updated_at' => $timestamp,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $parentId = DB::table('welfare_schemes')->where('slug', 'aswesuma')->value('id');

        if ($parentId !== null) {
            DB::table('welfare_schemes')->where('parent_id', $parentId)->update(['parent_id' => null]);
            DB::table('welfare_schemes')->where('id', $parentId)->delete();
        }

        Schema::table('welfare_schemes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
        });
    }
};
