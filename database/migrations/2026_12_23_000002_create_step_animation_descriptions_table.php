<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The first description of every animation station, in the five landing languages (the English and Indonesian ones are the
     * sentences that used to follow the name in `lang/<locale>/processes.php`).
     *
     * @var array<string, array<string, string>>
     */
    private const DESCRIPTIONS = [
        'loading' => ['en' => 'Parts are hung on the rack', 'id' => 'Benda digantung di rak', 'zh' => '零件挂在挂架上', 'ar' => 'تُعلَّق القطع على الحامل', 'ja' => '部品をラックに掛けます'],
        'unloading' => ['en' => 'Finished parts come off the rack', 'id' => 'Benda jadi dilepas dari rak', 'zh' => '成品从挂架上取下', 'ar' => 'تُنزَل القطع المنتهية عن الحامل', 'ja' => '仕上がった部品をラックから外します'],
        'soak_clean' => ['en' => 'Alkaline bath lifts oil and soil', 'id' => 'Bak alkali mengangkat minyak dan kotoran', 'zh' => '碱性槽液去除油污和脏污', 'ar' => 'حمام قلوي يزيل الزيت والأوساخ', 'ja' => 'アルカリ浴が油と汚れを浮かせます'],
        'electro_clean' => ['en' => 'Current scrubs the part with fine bubbles', 'id' => 'Arus listrik membersihkan benda dengan gelembung halus', 'zh' => '电流和细小气泡擦洗零件', 'ar' => 'التيار يفرك القطعة بفقاعات دقيقة', 'ja' => '電流と細かな泡で部品を洗います'],
        'acid_electro_clean' => ['en' => 'Current and acid scrub the part', 'id' => 'Arus dan asam membersihkan benda', 'zh' => '电流和酸共同清洗零件', 'ar' => 'التيار والحمض ينظفان القطعة', 'ja' => '電流と酸で部品を洗います'],
        'rinse_city' => ['en' => 'Spray and dip', 'id' => 'Semprot dan celup', 'zh' => '喷淋和浸洗', 'ar' => 'رش وغمر', 'ja' => 'スプレーと浸漬'],
        'rinse_ro' => ['en' => 'Clean spray and dip', 'id' => 'Semprot dan celup dengan air bersih', 'zh' => '用洁净水喷淋和浸洗', 'ar' => 'رش وغمر بماء نقي', 'ja' => 'きれいな水でのスプレーと浸漬'],
        'ultrasonic_rinse' => ['en' => 'Sound waves scrub the part', 'id' => 'Gelombang suara membersihkan benda', 'zh' => '超声波擦洗零件', 'ar' => 'موجات صوتية تفرك القطعة', 'ja' => '超音波で部品を洗います'],
        'hot_rinse' => ['en' => 'Heated water with steam', 'id' => 'Air hangat dengan uap', 'zh' => '加热的水和蒸汽', 'ar' => 'ماء ساخن مع بخار', 'ja' => '蒸気を伴う温水'],
        'drag_out' => ['en' => 'The bath drips off the lifted part', 'id' => 'Cairan bak menetes dari benda yang diangkat', 'zh' => '提起零件时槽液滴落', 'ar' => 'الحمام يتقطر من القطعة المرفوعة', 'ja' => '引き上げた部品から液が滴ります'],
        'acid_pickling' => ['en' => 'Acid removes rust and scale', 'id' => 'Asam melepas karat dan kerak', 'zh' => '酸去除锈蚀和氧化皮', 'ar' => 'الحمض يزيل الصدأ والقشور', 'ja' => '酸でさびやスケールを除きます'],
        'activation' => ['en' => 'Acid dip wakes up the surface', 'id' => 'Celup asam membangunkan permukaan', 'zh' => '酸浸唤醒表面', 'ar' => 'غمر حمضي يوقظ السطح', 'ja' => '酸浸漬で表面を活性化します'],
        'etching' => ['en' => 'The surface is roughened', 'id' => 'Permukaan dikasarkan', 'zh' => '表面被粗化', 'ar' => 'يُخشَّن السطح', 'ja' => '表面を粗くします'],
        'neutralization' => ['en' => 'The acid is neutralized', 'id' => 'Asam dinetralkan', 'zh' => '酸被中和', 'ar' => 'يُعادَل الحمض', 'ja' => '酸を中和します'],
        'catalyst' => ['en' => 'Catalyst particles settle on the part', 'id' => 'Partikel katalis menempel di benda', 'zh' => '催化剂颗粒沉积在零件上', 'ar' => 'تستقر جسيمات المحفز على القطعة', 'ja' => '触媒粒子が部品に付着します'],
        'plating_copper' => ['en' => 'Copper grows on the part', 'id' => 'Tembaga tumbuh di benda', 'zh' => '铜在零件上生长', 'ar' => 'ينمو النحاس على القطعة', 'ja' => '部品に銅が成長します'],
        'plating_nickel' => ['en' => 'Nickel grows on the part', 'id' => 'Nikel tumbuh di benda', 'zh' => '镍在零件上生长', 'ar' => 'ينمو النيكل على القطعة', 'ja' => '部品にニッケルが成長します'],
        'plating_chrome' => ['en' => 'Decorative chrome layer', 'id' => 'Lapisan krom dekoratif', 'zh' => '装饰性铬层', 'ar' => 'طبقة كروم زخرفية', 'ja' => '装飾用のクロム層'],
        'plating_hard_chrome' => ['en' => 'A thick chrome layer over hours', 'id' => 'Lapisan krom tebal selama berjam-jam', 'zh' => '数小时形成的厚铬层', 'ar' => 'طبقة كروم سميكة على مدى ساعات', 'ja' => '数時間かけて厚いクロム層ができます'],
        'plating_zinc' => ['en' => 'Zinc grows on the part', 'id' => 'Seng tumbuh di benda', 'zh' => '锌在零件上生长', 'ar' => 'ينمو الزنك على القطعة', 'ja' => '部品に亜鉛が成長します'],
        'plating_tin' => ['en' => 'Tin grows on the part', 'id' => 'Timah tumbuh di benda', 'zh' => '锡在零件上生长', 'ar' => 'ينمو القصدير على القطعة', 'ja' => '部品にスズが成長します'],
        'electroless_nickel' => ['en' => 'Nickel deposits without current', 'id' => 'Nikel menempel tanpa arus listrik', 'zh' => '无需通电即可沉积镍', 'ar' => 'يترسب النيكل دون تيار كهربائي', 'ja' => '電流なしでニッケルが析出します'],
        'anodizing' => ['en' => 'An oxide film grows on aluminium', 'id' => 'Lapisan oksida tumbuh di aluminium', 'zh' => '铝表面生成氧化膜', 'ar' => 'تنمو طبقة أكسيد على الألمنيوم', 'ja' => 'アルミニウムに酸化皮膜が育ちます'],
        'coloring' => ['en' => 'Dye fills the pores of the film', 'id' => 'Zat warna mengisi pori lapisan', 'zh' => '染料填充氧化膜的孔隙', 'ar' => 'تملأ الصبغة مسام الطبقة', 'ja' => '染料が皮膜の細孔を満たします'],
        'sealing' => ['en' => 'Hot water closes the pores', 'id' => 'Air panas menutup pori', 'zh' => '热水封闭孔隙', 'ar' => 'الماء الساخن يغلق المسام', 'ja' => '熱水で細孔を閉じます'],
        'passivation_blue' => ['en' => 'A blue film forms on the part', 'id' => 'Lapisan biru terbentuk di benda', 'zh' => '零件上形成蓝色膜层', 'ar' => 'تتكون طبقة زرقاء على القطعة', 'ja' => '部品に青い皮膜ができます'],
        'passivation_yellow' => ['en' => 'A yellow film forms on the part', 'id' => 'Lapisan kuning terbentuk di benda', 'zh' => '零件上形成黄色膜层', 'ar' => 'تتكون طبقة صفراء على القطعة', 'ja' => '部品に黄色い皮膜ができます'],
        'passivation_black' => ['en' => 'A black film forms on the part', 'id' => 'Lapisan hitam terbentuk di benda', 'zh' => '零件上形成黑色膜层', 'ar' => 'تتكون طبقة سوداء على القطعة', 'ja' => '部品に黒い皮膜ができます'],
        'phosphating' => ['en' => 'A crystalline phosphate coating', 'id' => 'Lapisan fosfat berkristal', 'zh' => '结晶状磷化膜', 'ar' => 'طبقة فوسفات بلورية', 'ja' => '結晶性のリン酸塩皮膜'],
        'protective_coat' => ['en' => 'Anti-tarnish, oil or sealer', 'id' => 'Anti tarnish, oli, atau sealer', 'zh' => '防变色剂、油或封闭剂', 'ar' => 'مانع للتلطخ أو زيت أو مادة مانعة للتسرب', 'ja' => '変色防止剤、油、またはシーラー'],
        'spin_dry' => ['en' => 'The basket flings the water off', 'id' => 'Keranjang memutar air hingga terlempar', 'zh' => '篮筐甩去水分', 'ar' => 'السلة تطرد الماء بالدوران', 'ja' => 'かごが水を遠心で飛ばします'],
        'drying' => ['en' => 'Warm air or oven', 'id' => 'Udara hangat atau oven', 'zh' => '热风或烘箱', 'ar' => 'هواء دافئ أو فرن', 'ja' => '温風またはオーブン'],
    ];

    /**
     * The description of each station of the step animations (`App\Enums\StepAnimation`), per landing language. The stations
     * themselves live in code; the admin only rewrites what is said about them.
     */
    public function up(): void
    {
        Schema::create('step_animation_descriptions', function (Blueprint $table): void {
            $table->id();
            $table->string('animation', 30);
            $table->string('locale', 5);
            $table->string('description', 200);
            $table->timestamps();

            $table->unique(['animation', 'locale']);
            $table->index('locale');
        });

        $now = now();
        $rows = [];

        foreach (self::DESCRIPTIONS as $animation => $byLocale) {
            foreach ($byLocale as $locale => $description) {
                $rows[] = ['animation' => $animation, 'locale' => $locale, 'description' => $description, 'created_at' => $now, 'updated_at' => $now];
            }
        }

        DB::table('step_animation_descriptions')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('step_animation_descriptions');
    }
};
