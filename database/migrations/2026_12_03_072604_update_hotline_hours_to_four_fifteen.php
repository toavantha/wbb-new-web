<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Move the published hotline hours from 4:30 PM to 4:15 PM.
     */
    public function up(): void
    {
        DB::table('contact_information')
            ->where('hotline_hours_en', 'Operates weekdays 8:30 AM – 4:30 PM')
            ->update(['hotline_hours_en' => 'Operates weekdays 8:30 AM – 4:15 PM']);

        DB::table('contact_information')
            ->where('hotline_hours_si', 'සතියේ දිනවල පෙ.ව. 8:30 – ප.ව. 4:30 දක්වා ක්‍රියාත්මක වේ')
            ->update(['hotline_hours_si' => 'සතියේ දිනවල පෙ.ව. 8:30 – ප.ව. 4:15 දක්වා ක්‍රියාත්මක වේ']);

        DB::table('contact_information')
            ->where('hotline_hours_ta', 'வார நாட்களில் காலை 8:30 – மாலை 4:30 வரை செயற்படும்')
            ->update(['hotline_hours_ta' => 'வார நாட்களில் காலை 8:30 – மாலை 4:15 வரை செயற்படும்']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('contact_information')
            ->where('hotline_hours_en', 'Operates weekdays 8:30 AM – 4:15 PM')
            ->update(['hotline_hours_en' => 'Operates weekdays 8:30 AM – 4:30 PM']);

        DB::table('contact_information')
            ->where('hotline_hours_si', 'සතියේ දිනවල පෙ.ව. 8:30 – ප.ව. 4:15 දක්වා ක්‍රියාත්මක වේ')
            ->update(['hotline_hours_si' => 'සතියේ දිනවල පෙ.ව. 8:30 – ප.ව. 4:30 දක්වා ක්‍රියාත්මක වේ']);

        DB::table('contact_information')
            ->where('hotline_hours_ta', 'வார நாட்களில் காலை 8:30 – மாலை 4:15 வரை செயற்படும்')
            ->update(['hotline_hours_ta' => 'வார நாட்களில் காலை 8:30 – மாலை 4:30 வரை செயற்படும்']);
    }
};
