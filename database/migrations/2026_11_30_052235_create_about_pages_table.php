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
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('content');
            $table->timestamps();
        });

        $timestamp = now();

        DB::table('about_pages')->insert([
            [
                'slug' => 'vision',
                'content' => json_encode($this->vision(), JSON_UNESCAPED_UNICODE),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'slug' => 'history',
                'content' => json_encode($this->history(), JSON_UNESCAPED_UNICODE),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function vision(): array
    {
        return [
            'en' => [
                'profile' => 'Institutional Profile',
                'summary' => 'Operating under the Ministry of Finance, Planning and Economic Development, established in terms of Section 3 of the Welfare Benefits Act, No. 24 of 2002.',
                'vision_label' => 'Our Vision',
                'vision_title' => 'Uplifting the Disadvantaged',
                'vision_text' => 'To become the forerunner in the journey of uplifting the living condition of those who are indeed in need in the Sri Lankan society.',
                'mission_label' => 'Our Mission',
                'mission_title' => 'Transparent Digital Governance',
                'mission_text' => 'To operate an integrated, transparent, and direct welfare benefits delivery system that harnesses digital technologies, reliable household data, and multi-tiered grievance mechanisms to empower marginalized communities.',
                'objectives_label' => 'Our Objectives',
                'objectives_intro' => 'The Board carries out the Welfare Benefits Act through these objectives.',
                'registry_title' => 'A fair social registry',
                'registry_text' => 'Create an objective, criteria-based social registry so social security reaches genuinely eligible families.',
                'criteria_title' => 'Criteria-Based Selection',
                'criteria_text' => 'Formulating 22 socio-economic indicators across asset ownership, health, and dependency.',
                'appeals_title' => 'Appeals & Grievances',
                'appeals_text' => 'Statutory committees at Divisional Secretary level to adjudicate claims and objections.',
            ],
            'si' => [
                'profile' => 'ආයතනික පැතිකඩ',
                'summary' => 'මුදල්, සැලසුම් සහ ආර්ථික සංවර්ධන අමාත්‍යාංශය යටතේ ක්‍රියාත්මක වන මෙම මණ්ඩලය, 2002 අංක 24 දරන සුබසාධක ප්‍රතිලාභ පනතේ 3 වන වගන්තිය අනුව පිහිටුවන ලදී.',
                'vision_label' => 'අපගේ දැක්ම',
                'vision_title' => 'අවාසිදායක තත්ත්වයේ සිටින ජනතාව නඟාසිටුවීම',
                'vision_text' => 'ශ්‍රී ලාංකික සමාජයේ සැබෑ අවශ්‍යතාවයෙන් පෙළෙන ජනතාවගේ ජීවන තත්ත්වය නඟාසිටුවීමේ ගමනේ පෙරගමන්කරු වීම.',
                'mission_label' => 'අපගේ මෙහෙවර',
                'mission_title' => 'විනිවිද පෙනෙන ඩිජිටල් පාලනය',
                'mission_text' => 'ඩිජිටල් තාක්ෂණය, විශ්වාසදායක ගෘහස්ථ දත්ත සහ බහු-මට්ටමේ පැමිණිලි යාන්ත්‍රණ භාවිතයෙන්, ආන්තික ප්‍රජාවන් සවිබල ගැන්වීම සඳහා ඒකාබද්ධ, විනිවිද පෙනෙන සහ සෘජු සුබසාධන ප්‍රතිලාභ බෙදාහැරීමේ පද්ධතියක් ක්‍රියාත්මක කිරීම.',
                'objectives_label' => 'අපගේ අරමුණු',
                'objectives_intro' => 'සුබසාධක ප්‍රතිලාභ පනත මණ්ඩලය ක්‍රියාත්මක කරන්නේ මෙම අරමුණු ඔස්සේය.',
                'registry_title' => 'සාධාරණ සමාජ ලේඛනයක්',
                'registry_text' => 'සමාජ ආරක්ෂණ ප්‍රතිලාභ සුදුසු පවුල් වෙත ළඟා වන පරිදි වෛෂයික නිර්ණායක මත පදනම් වූ සමාජ ලේඛනයක් නිර්මාණය කිරීම.',
                'criteria_title' => 'නිර්ණායක මත පදනම් වූ තේරීම',
                'criteria_text' => 'දේපළ හිමිකම, සෞඛ්‍යය සහ යැපීම් ඇතුළත් සමාජ-ආර්ථික දර්ශක 22ක් සකස් කිරීම.',
                'appeals_title' => 'අභියාචනා සහ පැමිණිලි',
                'appeals_text' => 'හිමිකම් සහ විරෝධතා විභාග කිරීමට ප්‍රාදේශීය ලේකම් මට්ටමේ ව්‍යවස්ථාපිත කමිටු පත් කිරීම.',
            ],
            'ta' => [
                'profile' => 'நிறுவன விவரக்குறிப்பு',
                'summary' => 'நிதி, திட்டமிடல் மற்றும் பொருளாதார அபிவிருத்தி அமைச்சின் கீழ் செயற்படும் இச்சபை, 2002 ஆம் ஆண்டின் 24 ஆம் இலக்க நலன்புரி நன்மைகள் சட்டத்தின் பிரிவு 3 இன் பிரகாரம் நிறுவப்பட்டது.',
                'vision_label' => 'எங்கள் நோக்கு',
                'vision_title' => 'பின்தங்கிய மக்களை மேம்படுத்துதல்',
                'vision_text' => 'இலங்கைச் சமூகத்தில் உண்மையாகவே தேவையிலுள்ளோரின் வாழ்க்கை நிலையை உயர்த்தும் பயணத்தில் முன்னோடியாகத் திகழ்தல்.',
                'mission_label' => 'எங்கள் பணிக்கூற்று',
                'mission_title' => 'வெளிப்படையான டிஜிட்டல் நிர்வாகம்',
                'mission_text' => 'டிஜிட்டல் தொழில்நுட்பங்கள், நம்பகமான குடும்பத் தரவுகள் மற்றும் பல்மட்ட முறைப்பாட்டு வழிமுறைகளைப் பயன்படுத்தி, ஒதுக்கப்பட்ட சமூகங்களை வலுப்படுத்தும் ஒருங்கிணைந்த, வெளிப்படையான மற்றும் நேரடி நலன்புரி நன்மை வழங்கல் முறையைச் செயற்படுத்துதல்.',
                'objectives_label' => 'எங்கள் நோக்கங்கள்',
                'objectives_intro' => 'நலன்புரி நன்மைகள் சட்டத்தை சபை இந்த நோக்கங்கள் மூலம் நிறைவேற்றுகிறது.',
                'registry_title' => 'நியாயமான சமூகப் பதிவேடு',
                'registry_text' => 'சமூகப் பாதுகாப்பு உண்மையில் தகுதியான குடும்பங்களைச் சென்றடையும் வகையில் புறநிலையான அளவுகோல் அடிப்படையிலான சமூகப் பதிவேட்டை உருவாக்குதல்.',
                'criteria_title' => 'அளவுகோல் அடிப்படையிலான தெரிவு',
                'criteria_text' => 'சொத்துடைமை, சுகாதாரம் மற்றும் தங்கியிருப்போர் உள்ளிட்ட 22 சமூக-பொருளாதாரக் குறிகாட்டிகளை உருவாக்குதல்.',
                'appeals_title' => 'மேன்முறையீடுகள் மற்றும் முறைப்பாடுகள்',
                'appeals_text' => 'கோரிக்கைகள் மற்றும் ஆட்சேபனைகளை விசாரிக்க பிரதேச செயலாளர் மட்டத்தில் சட்டபூர்வக் குழுக்களை அமைத்தல்.',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function history(): array
    {
        return [
            'en' => [
                'authority' => 'Statutory Authority',
                'summary' => 'Established under Welfare Benefits Act No. 24 of 2002',
                'history' => 'The Welfare Benefits Board (WBB) was established in terms of Section 3 of the Welfare Benefits Act, No. 24 of 2002, coming into full formal operation following the publication of the Gazette of the Democratic Socialist Republic of Sri Lanka Extraordinary No. 1952/22 on February 02, 2016.',
                'mandate' => 'The Hon. Minister of Finance appoints the Chairman and members of the Board in consultation with the Constitutional Council as stipulated under Section 2 of the Act. The primary statutory mission of the Board is to create an objective, criteria-based social registry to eliminate inclusion and exclusion errors and guarantee that social security allocations reach genuinely eligible families.',
            ],
            'si' => [
                'authority' => 'ව්‍යවස්ථාපිත බලධාරී ආයතනය',
                'summary' => '2002 අංක 24 දරන සුබසාධක ප්‍රතිලාභ පනත යටතේ පිහිටුවන ලදී',
                'history' => 'සුබසාධක ප්‍රතිලාභ මණ්ඩලය (WBB) පිහිටුවන ලද්දේ 2002 අංක 24 දරන සුබසාධක ප්‍රතිලාභ පනතේ 3 වන වගන්තිය අනුවය. 2016 පෙබරවාරි 2 දින ශ්‍රී ලංකා ප්‍රජාතාන්ත්‍රික සමාජවාදී ජනරජයේ අතිවිශේෂ ගැසට් පත්‍ර අංක 1952/22 ප්‍රකාශයට පත් කිරීමෙන් පසු එය විධිමත් ලෙස සම්පූර්ණයෙන් ක්‍රියාත්මක විය.',
                'mandate' => 'පනතේ 2 වන වගන්තිය අනුව ආණ්ඩුක්‍රම ව්‍යවස්ථා සභාව සමඟ සාකච්ඡා කර මුදල් අමාත්‍යවරයා විසින් මණ්ඩලයේ සභාපති සහ සාමාජිකයින් පත් කරනු ලැබේ. ඇතුළත් කිරීමේ සහ ඉවත් කිරීමේ දෝෂ අවම කරමින්, සමාජ ආරක්ෂණ ප්‍රතිලාභ සුදුසු පවුල් වෙත ළඟා වන බව සහතික කිරීම සඳහා වෛෂයික නිර්ණායක මත පදනම් වූ සමාජ ලේඛනයක් නිර්මාණය කිරීම මණ්ඩලයේ ප්‍රධාන ව්‍යවස්ථාපිත මෙහෙවරයි.',
            ],
            'ta' => [
                'authority' => 'சட்டபூர்வ அதிகாரசபை',
                'summary' => '2002 ஆம் ஆண்டின் 24 ஆம் இலக்க நலன்புரி நன்மைகள் சட்டத்தின் கீழ் நிறுவப்பட்டது',
                'history' => 'நலன்புரி நன்மைகள் சபை (WBB), 2002 ஆம் ஆண்டின் 24 ஆம் இலக்க நலன்புரி நன்மைகள் சட்டத்தின் பிரிவு 3 இன் பிரகாரம் நிறுவப்பட்டது. இலங்கை ஜனநாயக சோசலிசக் குடியரசின் 1952/22 ஆம் இலக்க அதிவிசேட வர்த்தமானி 2016 பெப்ரவரி 2 அன்று வெளியிடப்பட்டதைத் தொடர்ந்து சபை முழுமையாக உத்தியோகபூர்வமாகச் செயற்படத் தொடங்கியது.',
                'mandate' => 'சட்டத்தின் பிரிவு 2 இல் குறிப்பிடப்பட்டுள்ளவாறு, அரசியலமைப்புப் பேரவையுடன் கலந்தாலோசித்து நிதி அமைச்சர் சபையின் தலைவரையும் உறுப்பினர்களையும் நியமிக்கிறார். சேர்த்தல் மற்றும் நீக்கல் பிழைகளைக் குறைத்து, சமூகப் பாதுகாப்பு ஒதுக்கீடுகள் உண்மையில் தகுதியான குடும்பங்களைச் சென்றடைவதை உறுதிப்படுத்தும் புறநிலையான அளவுகோல் அடிப்படையிலான சமூகப் பதிவேட்டை உருவாக்குவதே சபையின் பிரதான சட்டபூர்வப் பணியாகும்.',
            ],
        ];
    }
};
