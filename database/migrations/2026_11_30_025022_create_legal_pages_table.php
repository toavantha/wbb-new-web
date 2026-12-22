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
        Schema::create('legal_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('title_si');
            $table->string('title_ta');
            $table->longText('body');
            $table->longText('body_si');
            $table->longText('body_ta');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $timestamp = now();

        DB::table('legal_pages')->insert(array_map(
            fn (array $page): array => [
                ...$page,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            $this->pages(),
        ));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_pages');
    }

    /**
     * @return array<int, array{slug: string, title: string, title_si: string, title_ta: string, body: string, body_si: string, body_ta: string, sort_order: int}>
     */
    private function pages(): array
    {
        return [
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'title_si' => 'පෞද්ගලිකත්ව ප්‍රතිපත්තිය',
                'title_ta' => 'தனியுரிமைக் கொள்கை',
                'sort_order' => 1,
                'body' => <<<'TEXT'
The Welfare Benefits Board of Sri Lanka explains on this page how information is collected from visitors to this website and how that information is managed.

When you send a message through the contact form, the Board collects your name, email address, telephone number if you provide one, the subject, and the message. Those details are used to reply to you and to send the inquiry to the relevant division. They are not sold and are not used for commercial advertising.

The website keeps a short session so your selected language and the contact-form security check can work. The contact form uses Cloudflare Turnstile to block automated messages. That check confirms a person submitted the form. It is not used to build a marketing profile.

Inquiry records are stored for authorized Board officers. They are kept for as long as needed to answer the inquiry and to meet public-record duties. To ask for a correction to details you submitted, email info@iwms.wbb.gov.lk or call the hotline 1924.

This notice applies to this website only. Official services opened from links on this site, including eServices and the Integrated Welfare Management System, follow their own privacy practices.
TEXT,
                'body_si' => <<<'TEXT'
ශ්‍රී ලංකා සුබසාධක ප්‍රතිලාභ මණ්ඩලය මෙම වෙබ් අඩවියට පැමිණෙන අයගෙන් තොරතුරු රැස් කරන ආකාරය සහ ඒවා කළමනාකරණය කරන ආකාරය මෙහි පැහැදිලි කරයි.

සම්බන්ධතා පෝරමයෙන් පණිවිඩයක් යවන විට, මණ්ඩලය ඔබේ නම, විද්‍යුත් තැපැල් ලිපිනය, ඔබ ලබා දුන්නේ නම් දුරකථන අංකය, මාතෘකාව සහ පණිවිඩය රැස් කරයි. ඒවා ඔබට පිළිතුරු දීමට සහ විමසීම අදාළ අංශයට යොමු කිරීමට පමණක් භාවිතා කරයි. ඒවා විකිණෙන්නේ නැත. වාණිජ දැන්වීම් සඳහා භාවිතා නොකරයි.

ඔබ තෝරාගත් භාෂාව සහ පෝරමයේ ආරක්ෂණ පරීක්ෂාව ක්‍රියා කිරීමට වෙබ් අඩවිය කෙටි සැසියක් තබා ගනී. ස්වයංක්‍රීය පණිවිඩ වැළැක්වීමට සම්බන්ධතා පෝරමය Cloudflare Turnstile භාවිතා කරයි. එම පරීක්ෂාව පුද්ගලයෙකු පෝරමය යවා ඇති බව තහවුරු කරයි. අලෙවිකරණ පැතිකඩක් සෑදීමට එය භාවිතා නොකරයි.

විමසීම් වාර්තා බලයලත් මණ්ඩල නිලධාරීන් සඳහා ගබඩා කරයි. විමසීමට පිළිතුරු දීමට සහ රාජ්‍ය වාර්තා යුතුකම් ඉටු කිරීමට අවශ්‍ය කාලය දක්වා ඒවා තබා ගනී. ඔබ යවා ඇති තොරතුරු නිවැරදි කරන ලෙස ඉල්ලීමට info@iwms.wbb.gov.lk වෙත ලියන්න, නැතහොත් 1924 අමතන්න.

මෙම දැන්වීම මෙම වෙබ් අඩවියට පමණක් අදාළ වේ. මෙම අඩවියේ සබැඳි හරහා විවෘත වන ඊ-සේවා සහ ඒකාබද්ධ සුබසාධන කළමනාකරණ පද්ධතිය ඇතුළු නිල සේවා තමන්ගේම පෞද්ගලිකත්ව පිළිවෙත් අනුගමනය කරයි.
TEXT,
                'body_ta' => <<<'TEXT'
இலங்கை நலன்புரி நன்மைகள் சபை இந்த இணையதளத்திற்கு வருபவர்களிடமிருந்து தகவல்கள் எவ்வாறு சேகரிக்கப்படுகின்றன என்பதையும் அவை எவ்வாறு நிர்வகிக்கப்படுகின்றன என்பதையும் இந்தப் பக்கத்தில் விளக்குகிறது.

தொடர்பு படிவம் வழியாக செய்தி அனுப்பும்போது, சபை உங்கள் பெயர், மின்னஞ்சல் முகவரி, நீங்கள் வழங்கினால் தொலைபேசி எண், தலைப்பு மற்றும் செய்தியைச் சேகரிக்கிறது. அவை உங்களுக்கு பதிலளிக்கவும் விசாரணையை சம்பந்தப்பட்ட பிரிவுக்கு அனுப்பவும் மட்டுமே பயன்படுத்தப்படுகின்றன. அவை விற்கப்படுவதில்லை. வணிக விளம்பரத்திற்குப் பயன்படுத்தப்படுவதில்லை.

நீங்கள் தேர்ந்தெடுத்த மொழியும் படிவப் பாதுகாப்புச் சரிபார்ப்பும் செயல்பட இந்த இணையதளம் குறுகிய அமர்வை வைத்திருக்கிறது. தானியங்கி செய்திகளைத் தடுக்க தொடர்பு படிவம் Cloudflare Turnstile ஐப் பயன்படுத்துகிறது. ஒரு நபர் படிவத்தை அனுப்பியதை அந்தச் சரிபார்ப்பு உறுதிப்படுத்துகிறது. சந்தைப்படுத்தல் சுயவிவரத்தை உருவாக்க அது பயன்படுத்தப்படுவதில்லை.

விசாரணைப் பதிவுகள் அதிகாரம் பெற்ற சபை அலுவலர்களுக்காகச் சேமிக்கப்படுகின்றன. விசாரணைக்குப் பதிலளிக்கவும் பொதுப் பதிவுக் கடமைகளை நிறைவேற்றவும் தேவையான காலம் வரை அவை வைக்கப்படுகின்றன. நீங்கள் அனுப்பிய விவரங்களைத் திருத்துமாறு கேட்க info@iwms.wbb.gov.lk என்ற முகவரிக்கு எழுதுங்கள் அல்லது 1924 ஐ அழைக்கவும்.

இந்த அறிவிப்பு இந்த இணையதளத்திற்கு மட்டுமே பொருந்தும். இந்தத் தளத்தின் இணைப்புகள் வழியாகத் திறக்கப்படும் மின் சேவைகள் மற்றும் ஒருங்கிணைந்த நலன்புரி மேலாண்மை முறைமை உட்பட அதிகாரப்பூர்வ சேவைகள் தத்தமது தனியுரிமை நடைமுறைகளைப் பின்பற்றுகின்றன.
TEXT,
            ],
            [
                'slug' => 'copyright-notice',
                'title' => 'Copyright Notice',
                'title_si' => 'ප්‍රකාශන හිමිකම් දැන්වීම',
                'title_ta' => 'பதிப்புரிமை அறிவிப்பு',
                'sort_order' => 2,
                'body' => <<<'TEXT'
Unless a page or document states otherwise, the text, photographs, publications, and marks on this website belong to the Welfare Benefits Board of Sri Lanka.

You may read, download, and print material for your own reference, for study, or to apply for a welfare benefit. You may quote a short passage if you name the Welfare Benefits Board as the source and do not suggest that the Board endorses your work.

You may not copy the website design, the Board logo, or a substantial part of a publication for commercial use, and you may not present Board material as your own, without written permission from the Board. Acts, gazettes, and circulars also remain subject to the rules under which they were published.

To request permission, write to info@iwms.wbb.gov.lk.
TEXT,
                'body_si' => <<<'TEXT'
පිටුවක හෝ ලේඛනයක වෙනත් ආකාරයකින් සඳහන් නොවන්නේ නම්, මෙම වෙබ් අඩවියේ පෙළ, ඡායාරූප, ප්‍රකාශන සහ ලාංඡන ශ්‍රී ලංකා සුබසාධක ප්‍රතිලාභ මණ්ඩලයට අයත් වේ.

ඔබේම යොමුව සඳහා, අධ්‍යයනය සඳහා, හෝ සුබසාධන ප්‍රතිලාභයක් සඳහා අයදුම් කිරීමට ද්‍රව්‍ය කියවීමට, බාගත කිරීමට සහ මුද්‍රණය කිරීමට ඔබට හැකිය. කෙටි උපුටා දැක්වීමකදී සුබසාධක ප්‍රතිලාභ මණ්ඩලය මූලාශ්‍රය ලෙස නම් කරන්න. මණ්ඩලය ඔබේ කාර්යය අනුමත කරන බව යෝජනා නොකරන්න.

ලිඛිත අවසරයකින් තොරව වෙබ් අඩවි නිර්මාණය, මණ්ඩල ලාංඡනය, හෝ ප්‍රකාශනයක සැලකිය යුතු කොටසක් වාණිජ භාවිතය සඳහා පිටපත් නොකරන්න. මණ්ඩල ද්‍රව්‍ය ඔබේම ද්‍රව්‍ය ලෙස ඉදිරිපත් නොකරන්න. පනත්, ගැසට් සහ චක්‍රලේඛ ඒවා ප්‍රකාශයට පත් කළ රීතිවලට ද යටත් වේ.

අවසරය ඉල්ලීමට info@iwms.wbb.gov.lk වෙත ලියන්න.
TEXT,
                'body_ta' => <<<'TEXT'
ஒரு பக்கம் அல்லது ஆவணம் வேறுவிதமாகக் கூறாவிட்டால், இந்த இணையதளத்திலுள்ள உரை, புகைப்படங்கள், வெளியீடுகள் மற்றும் அடையாளங்கள் இலங்கை நலன்புரி நன்மைகள் சபைக்குச் சொந்தமானவை.

உங்கள் சொந்த குறிப்புக்காக, கற்றலுக்காக, அல்லது நலன்புரி நன்மைக்கு விண்ணப்பிக்க, உள்ளடக்கத்தைப் படிக்கவும், பதிவிறக்கவும், அச்சிடவும் உங்களுக்கு அனுமதி உண்டு. குறுகிய மேற்கோளில் நலன்புரி நன்மைகள் சபையை மூலமாகக் குறிப்பிடுங்கள். சபை உங்கள் பணியை அங்கீகரிப்பதாகக் காட்டாதீர்கள்.

எழுத்து அனுமதியின்றி இணையதள வடிவமைப்பு, சபை சின்னம், அல்லது ஒரு வெளியீட்டின் கணிசமான பகுதியை வணிகப் பயன்பாட்டிற்கு நகலெடுக்கக் கூடாது. சபை உள்ளடக்கத்தை உங்களுடையதாகக் காட்டக் கூடாது. சட்டங்கள், வர்த்தமானிகள் மற்றும் சுற்றறிக்கைகள் அவை வெளியிடப்பட்ட விதிகளுக்கும் உட்பட்டவை.

அனுமதி கோர info@iwms.wbb.gov.lk என்ற முகவரிக்கு எழுதுங்கள்.
TEXT,
            ],
            [
                'slug' => 'disclaimer',
                'title' => 'Disclaimer',
                'title_si' => 'වියාචනය',
                'title_ta' => 'பொறுப்புத் துறப்பு',
                'sort_order' => 3,
                'body' => <<<'TEXT'
The information on this website is published to help the public understand the work of the Welfare Benefits Board. It is general information. It is not legal advice. Whether a household can receive a benefit is decided under the Welfare Benefits Act, No. 24 of 2002, and under the rules and notices in force at the time.

The Board works to keep these pages accurate. It does not guarantee that every page is complete or free of error. A benefit is granted or refused through the official application, verification, and appeal process, not by reading this website alone.

Links to other government systems are given for convenience. The Board is not responsible for the content or availability of those external sites.

To the extent allowed by the law of Sri Lanka, the Board is not liable for loss that comes from using this website or from relying on information that has since been updated.
TEXT,
                'body_si' => <<<'TEXT'
මෙම වෙබ් අඩවියේ තොරතුරු සුබසාධක ප්‍රතිලාභ මණ්ඩලයේ කාර්යය මහජනතාවට තේරුම් කර දීමට ප්‍රකාශයට පත් කර ඇත. එය සාමාන්‍ය තොරතුරකි. එය නීති උපදෙස් නොවේ. ගෘහ ඒකකයකට ප්‍රතිලාභයක් ලැබිය හැකිද යන්න 2002 අංක 24 දරන සුබසාධක ප්‍රතිලාභ පනත සහ එවේලේ බලාත්මක රීති සහ දැන්වීම් යටතේ තීරණය වේ.

මණ්ඩලය මෙම පිටු නිවැරදිව තබා ගැනීමට කටයුතු කරයි. සෑම පිටුවක්ම සම්පූර්ණ බව හෝ දෝෂ රහිත බව සහතික නොකරයි. ප්‍රතිලාභයක් ලබා දීම හෝ ප්‍රතික්ෂේප කිරීම නිල අයදුම්, සත්‍යාපන සහ අභියාචන ක්‍රියාවලිය හරහා සිදු වේ. මෙම වෙබ් අඩවිය කියවීමෙන් පමණක් එය සිදු නොවේ.

වෙනත් රජයේ පද්ධතිවලට සබැඳි පහසුව සඳහා ලබා දී ඇත. එම බාහිර අඩවිවල අන්තර්ගතය හෝ ලබා ගත හැකි බව පිළිබඳව මණ්ඩලය වගකිව යුතු නොවේ.

ශ්‍රී ලංකා නීතියෙන් ඉඩ දෙන ප්‍රමාණයට, මෙම වෙබ් අඩවිය භාවිතයෙන් හෝ පසුව යාවත්කාලීන කළ තොරතුරු මත රඳා සිටීමෙන් සිදුවන පාඩුවක් සඳහා මණ්ඩලය වගකිව යුතු නොවේ.
TEXT,
                'body_ta' => <<<'TEXT'
இந்த இணையதளத்திலுள்ள தகவல் நலன்புரி நன்மைகள் சபையின் பணியைப் பொதுமக்கள் புரிந்துகொள்ள உதவுவதற்காக வெளியிடப்படுகிறது. இது பொதுவான தகவல். இது சட்ட ஆலோசனை அல்ல. ஒரு குடும்பத்திற்கு நன்மை கிடைக்குமா என்பது 2002 ஆம் ஆண்டின் 24 ஆம் இலக்க நலன்புரி நன்மைகள் சட்டத்தின் கீழும் அப்போது நடைமுறையிலுள்ள விதிகள் மற்றும் அறிவிப்புகளின் கீழும் தீர்மானிக்கப்படுகிறது.

இந்தப் பக்கங்களைச் சரியாக வைத்திருக்க சபை முயல்கிறது. ஒவ்வொரு பக்கமும் முழுமையானது அல்லது பிழையற்றது என்று உறுதி அளிப்பதில்லை. ஒரு நன்மை வழங்கப்படுவதும் மறுக்கப்படுவதும் அதிகாரப்பூர்வ விண்ணப்பம், சரிபார்ப்பு மற்றும் மேன்முறையீட்டுச் செயல்முறை வழியாகவே நடைபெறும். இந்த இணையதளத்தைப் படிப்பதால் மட்டும் அது நடைபெறாது.

பிற அரச முறைமைகளுக்கான இணைப்புகள் வசதிக்காக வழங்கப்படுகின்றன. அந்த வெளிப்புறத் தளங்களின் உள்ளடக்கம் அல்லது கிடைக்கும் தன்மைக்குச் சபை பொறுப்பல்ல.

இலங்கைச் சட்டம் அனுமதிக்கும் அளவிற்கு, இந்த இணையதளத்தைப் பயன்படுத்துவதால் அல்லது பின்னர் புதுப்பிக்கப்பட்ட தகவலை நம்புவதால் ஏற்படும் இழப்புக்குச் சபை பொறுப்பல்ல.
TEXT,
            ],
        ];
    }
};
