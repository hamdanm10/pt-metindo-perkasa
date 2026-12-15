<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;

/**
 * The data of the ten plating processes in `docs/references/10 PROSES PLATING 2026(2).xlsx`, ready for the
 * ProcessCatalogSeeder: categories, products, processes and their steps, in the five landing languages
 * (en, id, zh, ar, ja). A step is `[name, animation, time, temperature, current, rectifier, products]`, written as it
 * is in the sheet (cleaned of typos); the seeder turns the numbers into a sentence in each language.
 *
 * Where the sheet is ambiguous the choice is noted next to it.
 */
final class ProcessCatalogData
{
    public const LOCALES = ['en', 'id', 'zh', 'ar', 'ja'];

    /**
     * What a station does, in each language (one sentence, used as the step description).
     *
     * @return array<string, array<string, string>>
     */
    public static function stations(): array
    {
        return [
            'loading' => ['en' => 'The parts are hung on the rack and sent to the line.', 'id' => 'Benda digantung di rak lalu dikirim ke lini proses.', 'zh' => '将零件挂在挂架上并送入生产线。', 'ar' => 'تُعلَّق القطع على الحامل وتُرسل إلى خط المعالجة.', 'ja' => '部品をラックに掛けてラインへ送ります。'],
            'unloading' => ['en' => 'The finished parts are taken off the rack.', 'id' => 'Benda yang sudah jadi dilepas dari rak.', 'zh' => '将完成的零件从挂架上取下。', 'ar' => 'تُنزَل القطع المنتهية من الحامل.', 'ja' => '仕上がった部品をラックから外します。'],
            'soak_clean' => ['en' => 'A soak bath lifts oil and soil off the surface.', 'id' => 'Bak rendam mengangkat minyak dan kotoran dari permukaan.', 'zh' => '浸泡槽去除表面的油污和脏污。', 'ar' => 'يزيل حوض النقع الزيوت والأوساخ عن السطح.', 'ja' => '浸漬槽で表面の油分や汚れを落とします。'],
            'electro_clean' => ['en' => 'Electric current scrubs the surface with fine bubbles.', 'id' => 'Arus listrik membersihkan permukaan dengan gelembung halus.', 'zh' => '电流产生细小气泡，彻底清洁表面。', 'ar' => 'يُنظِّف التيار الكهربائي السطح بفقاعات دقيقة.', 'ja' => '電流で発生する細かい泡が表面を洗浄します。'],
            'acid_electro_clean' => ['en' => 'Current and hydrochloric acid clean and activate the surface.', 'id' => 'Arus dan asam klorida membersihkan sekaligus mengaktifkan permukaan.', 'zh' => '电流与盐酸共同清洁并活化表面。', 'ar' => 'يُنظِّف التيار وحمض الهيدروكلوريك السطح ويُنشِّطانه.', 'ja' => '電流と塩酸で表面を洗浄・活性化します。'],
            'rinse_city' => ['en' => 'City water rinses off the previous bath.', 'id' => 'Air kota membilas sisa cairan bak sebelumnya.', 'zh' => '用自来水冲洗掉上一槽的残液。', 'ar' => 'تغسل مياه المدينة بقايا الحوض السابق.', 'ja' => '水道水で前の槽の液を洗い流します。'],
            'rinse_ro' => ['en' => 'Clean RO water rinses the part without leaving spots.', 'id' => 'Air RO yang bersih membilas benda tanpa meninggalkan noda.', 'zh' => '洁净的反渗透水冲洗零件，不留水渍。', 'ar' => 'تغسل مياه التناضح العكسي النظيفة القطعة دون ترك بقع.', 'ja' => '清浄なRO水でしみを残さず洗い流します。'],
            'ultrasonic_rinse' => ['en' => 'Ultrasonic waves shake loose the last traces of dirt.', 'id' => 'Gelombang ultrasonik melepas sisa kotoran terakhir.', 'zh' => '超声波震落最后残留的污垢。', 'ar' => 'تُزيل الموجات فوق الصوتية آخر آثار الأوساخ.', 'ja' => '超音波で最後の汚れを振り落とします。'],
            'hot_rinse' => ['en' => 'Hot RO water warms the part so it dries fast and clean.', 'id' => 'Air RO panas menghangatkan benda agar cepat kering dan bersih.', 'zh' => '热的反渗透水使零件升温，干燥更快更干净。', 'ar' => 'تُسخِّن مياه التناضح العكسي الساخنة القطعة لتجف بسرعة ونظافة.', 'ja' => '温かいRO水で部品を温め、素早くきれいに乾燥させます。'],
            'drag_out' => ['en' => 'The part is lifted and the bath drips back into the tank.', 'id' => 'Benda diangkat dan cairan bak menetes kembali ke tangki.', 'zh' => '提起零件，槽液滴回槽中。', 'ar' => 'تُرفع القطعة ويقطر سائل الحوض عائداً إلى الخزان.', 'ja' => '部品を持ち上げ、液を槽に滴下させて戻します。'],
            'acid_pickling' => ['en' => 'Acid removes rust and scale from the metal.', 'id' => 'Asam melepas karat dan kerak dari logam.', 'zh' => '酸液去除金属表面的锈蚀和氧化皮。', 'ar' => 'يزيل الحمض الصدأ والقشور عن المعدن.', 'ja' => '酸で金属の錆やスケールを除去します。'],
            'activation' => ['en' => 'A short acid dip wakes up the surface so the next layer sticks.', 'id' => 'Celup asam singkat mengaktifkan permukaan agar lapisan berikutnya menempel.', 'zh' => '短时酸浸活化表面，使下一层镀层附着牢固。', 'ar' => 'يُنشِّط غمر قصير في الحمض السطح ليلتصق الطلاء التالي.', 'ja' => '短時間の酸浸漬で表面を活性化し、次の層を密着させます。'],
            'etching' => ['en' => 'The surface is lightly etched so the coating can grip.', 'id' => 'Permukaan dietsa tipis agar lapisan dapat menempel kuat.', 'zh' => '对表面进行轻微蚀刻，使镀层更好地附着。', 'ar' => 'يُحفَر السطح حفراً خفيفاً ليتشبث به الطلاء.', 'ja' => '表面を軽くエッチングし、皮膜の密着を高めます。'],
            'neutralization' => ['en' => 'Leftover acid is neutralized before the next bath.', 'id' => 'Sisa asam dinetralkan sebelum masuk bak berikutnya.', 'zh' => '在进入下一槽前中和残留的酸。', 'ar' => 'تُعادَل بقايا الحمض قبل الحوض التالي.', 'ja' => '次の槽に入る前に残った酸を中和します。'],
            'catalyst' => ['en' => 'Palladium particles settle on the plastic and start the plating.', 'id' => 'Partikel paladium menempel di plastik dan memulai pelapisan.', 'zh' => '钯粒子沉积在塑料表面，引发后续镀层。', 'ar' => 'تستقر جسيمات البلاديوم على البلاستيك وتبدأ الطلاء.', 'ja' => 'パラジウム粒子がプラスチックに付着し、めっきの核になります。'],
            'plating_copper' => ['en' => 'Copper ions move to the part and build a copper layer.', 'id' => 'Ion tembaga bergerak ke benda dan membentuk lapisan tembaga.', 'zh' => '铜离子迁移到零件上，形成铜镀层。', 'ar' => 'تتحرك أيونات النحاس إلى القطعة وتكوّن طبقة نحاسية.', 'ja' => '銅イオンが部品へ移動し、銅の層をつくります。'],
            'plating_nickel' => ['en' => 'Nickel ions move to the part and build a smooth nickel layer.', 'id' => 'Ion nikel bergerak ke benda dan membentuk lapisan nikel yang halus.', 'zh' => '镍离子迁移到零件上，形成平滑的镍镀层。', 'ar' => 'تتحرك أيونات النيكل إلى القطعة وتكوّن طبقة نيكل ناعمة.', 'ja' => 'ニッケルイオンが部品へ移動し、滑らかなニッケル層をつくります。'],
            'plating_chrome' => ['en' => 'A thin decorative chrome layer gives the bright mirror finish.', 'id' => 'Lapisan krom dekoratif tipis memberi hasil akhir mengkilap seperti cermin.', 'zh' => '一层薄薄的装饰铬带来明亮的镜面效果。', 'ar' => 'تمنح طبقة الكروم الزخرفية الرقيقة لمعاناً يشبه المرآة.', 'ja' => '薄い装飾クロムが鏡のような光沢を与えます。'],
            'plating_hard_chrome' => ['en' => 'A thick hard chrome layer grows over hours for wear resistance.', 'id' => 'Lapisan hard chrome yang tebal tumbuh selama berjam-jam untuk ketahanan aus.', 'zh' => '厚厚的硬铬层经数小时生成，提升耐磨性。', 'ar' => 'تنمو طبقة الكروم الصلب السميكة على مدى ساعات لمقاومة البلى.', 'ja' => '数時間かけて厚い硬質クロム層を形成し、耐摩耗性を高めます。'],
            'plating_zinc' => ['en' => 'Zinc ions build a protective zinc layer against corrosion.', 'id' => 'Ion seng membentuk lapisan seng pelindung dari korosi.', 'zh' => '锌离子形成防腐蚀的保护锌层。', 'ar' => 'تكوّن أيونات الزنك طبقة زنك واقية من التآكل.', 'ja' => '亜鉛イオンが腐食を防ぐ亜鉛の保護層をつくります。'],
            'plating_tin' => ['en' => 'Tin ions build a bright, solderable tin layer.', 'id' => 'Ion timah membentuk lapisan timah yang terang dan mudah disolder.', 'zh' => '锡离子形成光亮且可焊接的锡层。', 'ar' => 'تكوّن أيونات القصدير طبقة قصدير لامعة قابلة للّحام.', 'ja' => 'スズイオンが光沢のあるはんだ付け可能なスズ層をつくります。'],
            'electroless_nickel' => ['en' => 'Nickel deposits evenly by chemical reaction, without electric current.', 'id' => 'Nikel menempel merata lewat reaksi kimia, tanpa arus listrik.', 'zh' => '镍通过化学反应均匀沉积，无需通电。', 'ar' => 'يترسب النيكل بانتظام بتفاعل كيميائي دون تيار كهربائي.', 'ja' => '電流を使わず、化学反応でニッケルを均一に析出させます。'],
            'anodizing' => ['en' => 'An oxide film grows on the aluminium surface.', 'id' => 'Lapisan oksida tumbuh di permukaan aluminium.', 'zh' => '铝表面生成氧化膜。', 'ar' => 'ينمو غشاء أكسيدي على سطح الألومنيوم.', 'ja' => 'アルミニウムの表面に酸化皮膜が成長します。'],
            'coloring' => ['en' => 'Dye fills the pores of the oxide film.', 'id' => 'Zat warna mengisi pori-pori lapisan oksida.', 'zh' => '染料填充氧化膜的微孔。', 'ar' => 'تملأ الصبغة مسام الغشاء الأكسيدي.', 'ja' => '染料が酸化皮膜の細孔を満たします。'],
            'sealing' => ['en' => 'Hot water closes the pores and locks the color in.', 'id' => 'Air panas menutup pori-pori dan mengunci warna.', 'zh' => '热水封闭微孔，锁住颜色。', 'ar' => 'يغلق الماء الساخن المسام ويثبّت اللون.', 'ja' => '熱水で細孔を閉じ、色を封じ込めます。'],
            'passivation_blue' => ['en' => 'A thin blue conversion film protects the surface.', 'id' => 'Lapisan konversi biru tipis melindungi permukaan.', 'zh' => '一层薄薄的蓝色转化膜保护表面。', 'ar' => 'يحمي غشاء تحويل أزرق رقيق السطح.', 'ja' => '薄い青色の化成皮膜が表面を保護します。'],
            'passivation_yellow' => ['en' => 'A thin yellow conversion film protects the surface.', 'id' => 'Lapisan konversi kuning tipis melindungi permukaan.', 'zh' => '一层薄薄的黄色转化膜保护表面。', 'ar' => 'يحمي غشاء تحويل أصفر رقيق السطح.', 'ja' => '薄い黄色の化成皮膜が表面を保護します。'],
            'passivation_black' => ['en' => 'A thin black conversion film protects the surface.', 'id' => 'Lapisan konversi hitam tipis melindungi permukaan.', 'zh' => '一层薄薄的黑色转化膜保护表面。', 'ar' => 'يحمي غشاء تحويل أسود رقيق السطح.', 'ja' => '薄い黒色の化成皮膜が表面を保護します。'],
            'phosphating' => ['en' => 'A crystalline manganese phosphate coating forms on the surface.', 'id' => 'Lapisan mangan fosfat berkristal terbentuk di permukaan.', 'zh' => '表面形成结晶状的磷酸锰皮膜。', 'ar' => 'يتكوّن طلاء فوسفات المنغنيز البلوري على السطح.', 'ja' => '表面に結晶質のリン酸マンガン皮膜が形成されます。'],
            'protective_coat' => ['en' => 'A protective coat keeps the surface from tarnishing or rusting.', 'id' => 'Lapisan pelindung mencegah permukaan kusam atau berkarat.', 'zh' => '保护层防止表面变色或生锈。', 'ar' => 'تمنع طبقة الحماية السطح من التبقع أو الصدأ.', 'ja' => '保護皮膜が変色や錆から表面を守ります。'],
            'spin_dry' => ['en' => 'The spin dryer flings the water off the parts.', 'id' => 'Spin dryer melempar air hingga lepas dari benda.', 'zh' => '甩干机将零件上的水甩掉。', 'ar' => 'تقذف المجفِّفة الدوّارة الماء عن القطع.', 'ja' => '遠心乾燥機が部品の水を振り飛ばします。'],
            'drying' => ['en' => 'Warm air dries the parts completely.', 'id' => 'Udara hangat mengeringkan benda sepenuhnya.', 'zh' => '热风将零件彻底吹干。', 'ar' => 'يجفف الهواء الدافئ القطع تماماً.', 'ja' => '温風で部品を完全に乾燥させます。'],
        ];
    }

    /**
     * The words around the numbers of a step (time, temperature, current, rectifier) and its units.
     *
     * @return array<string, array<string, string>>
     */
    public static function labels(): array
    {
        return [
            'en' => ['time' => 'Time', 'temp' => 'Temperature', 'current' => 'Current density', 'rectifier' => 'Rectifier', 'room' => 'Room temperature', 'min' => 'min', 'sec' => 'sec', 'hour' => 'h'],
            'id' => ['time' => 'Waktu', 'temp' => 'Suhu', 'current' => 'Rapat arus', 'rectifier' => 'Rectifier', 'room' => 'Suhu ruang', 'min' => 'menit', 'sec' => 'detik', 'hour' => 'jam'],
            'zh' => ['time' => '时间', 'temp' => '温度', 'current' => '电流密度', 'rectifier' => '整流器', 'room' => '室温', 'min' => '分钟', 'sec' => '秒', 'hour' => '小时'],
            'ar' => ['time' => 'الوقت', 'temp' => 'درجة الحرارة', 'current' => 'كثافة التيار', 'rectifier' => 'المقوّم', 'room' => 'درجة حرارة الغرفة', 'min' => 'دقيقة', 'sec' => 'ثانية', 'hour' => 'ساعة'],
            'ja' => ['time' => '時間', 'temp' => '温度', 'current' => '電流密度', 'rectifier' => '整流器', 'room' => '室温', 'min' => '分', 'sec' => '秒', 'hour' => '時間'],
        ];
    }

    /**
     * @return list<array{name: string, image: string, descriptions: array<string, string>}>
     */
    public static function categories(): array
    {
        return [
            ['name' => 'Decorative Plating', 'image' => 'service-electroplating.jpg', 'descriptions' => [
                'en' => 'Bright multi-layer finishes for appearance: nickel and chrome, copper under-layers, and plating on plastic.',
                'id' => 'Lapisan akhir berlapis yang mengilap untuk tampilan: nikel dan krom, lapisan dasar tembaga, serta pelapisan pada plastik.',
                'zh' => '注重外观的多层光亮镀层：镍铬、铜底层以及塑料电镀。',
                'ar' => 'تشطيبات متعددة الطبقات لامعة للمظهر: النيكل والكروم وطبقات النحاس التحتية والطلاء على البلاستيك.',
                'ja' => '外観のための光沢のある多層めっき：ニッケル・クロム、銅下地、プラスチックへのめっき。',
            ]],
            ['name' => 'Functional Plating', 'image' => 'service-chemical-supply.jpg', 'descriptions' => [
                'en' => 'Coatings that do a job: corrosion protection, wear resistance, solderability and bearing surfaces.',
                'id' => 'Lapisan yang punya fungsi: tahan korosi, tahan aus, mudah disolder, dan permukaan bantalan.',
                'zh' => '具有实际功能的镀层：防腐蚀、耐磨、可焊接以及轴承表面。',
                'ar' => 'طلاءات ذات وظيفة: الحماية من التآكل ومقاومة البلى وقابلية اللحام وأسطح المحامل.',
                'ja' => '機能を果たす皮膜：防食、耐摩耗、はんだ付け性、軸受面。',
            ]],
            ['name' => 'Anodizing', 'image' => 'service-consultation.jpg', 'descriptions' => [
                'en' => 'An oxide film grown on aluminium, which can be dyed and sealed.',
                'id' => 'Lapisan oksida yang ditumbuhkan pada aluminium, bisa diwarnai dan disegel.',
                'zh' => '在铝上生长的氧化膜，可染色并封孔。',
                'ar' => 'غشاء أكسيدي ينمو على الألومنيوم ويمكن صبغه وإغلاقه.',
                'ja' => 'アルミニウムに成長させる酸化皮膜。着色と封孔ができます。',
            ]],
            ['name' => 'Phosphating', 'image' => 'sample-business.jpg', 'descriptions' => [
                'en' => 'Conversion coatings that protect steel and help parts run smoothly together.',
                'id' => 'Lapisan konversi yang melindungi baja dan membuat komponen bergesekan lebih halus.',
                'zh' => '保护钢材并使零件配合更顺滑的转化膜。',
                'ar' => 'طلاءات تحويلية تحمي الفولاذ وتجعل القطع تعمل معاً بسلاسة.',
                'ja' => '鋼を保護し、部品同士の摺動を滑らかにする化成皮膜。',
            ]],
        ];
    }

    /**
     * Products named in the sheet (the brands) and the chemicals its steps use. `image` is a file in docs/references.
     *
     * @return array<string, array{name: string, descriptions: array<string, string>}>
     */
    public static function products(): array
    {
        $chem = fn (string $name, string $en, string $id, string $zh, string $ar, string $ja): array => ['name' => $name, 'descriptions' => ['en' => $en, 'id' => $id, 'zh' => $zh, 'ar' => $ar, 'ja' => $ja]];

        return [
            'ck800-rack' => $chem('CK 800 (Rack)', 'Alkaline zinc plating for rack work.', 'Pelapisan seng alkali untuk proses rak.', '用于挂镀的碱性镀锌。', 'طلاء زنك قلوي للعمل على الحامل.', 'ラック用のアルカリ性亜鉛めっき。'),
            'ck800-barrel' => $chem('CK 800 (Barrel)', 'Alkaline zinc plating for barrel work.', 'Pelapisan seng alkali untuk proses barel.', '用于滚镀的碱性镀锌。', 'طلاء زنك قلوي للعمل في البرميل.', 'バレル用のアルカリ性亜鉛めっき。'),
            'ecozin-540-cpi' => $chem('Ecozin 540 CPI', 'Zinc plating with an ammonium chloride base.', 'Pelapisan seng berbasis amonium klorida.', '氯化铵体系镀锌。', 'طلاء زنك بأساس كلوريد الأمونيوم.', '塩化アンモニウム系の亜鉛めっき。'),
            'ecozin-570-cp' => $chem('Ecozin 570 CP', 'Zinc plating with an ammonium chloride and potassium chloride base.', 'Pelapisan seng berbasis amonium klorida dan kalium klorida.', '氯化铵与氯化钾体系镀锌。', 'طلاء زنك بأساس كلوريد الأمونيوم وكلوريد البوتاسيوم.', '塩化アンモニウムと塩化カリウム系の亜鉛めっき。'),
            'rt-130' => $chem('RT-130', 'Manganese phosphate bath.', 'Bak mangan fosfat.', '磷酸锰槽液。', 'حوض فوسفات المنغنيز.', 'リン酸マンガン処理液。'),
            'palladium-activator' => $chem('Palladium Activator', 'Catalyst that prepares plastic for electroless nickel.', 'Katalis yang menyiapkan plastik untuk nikel tanpa listrik.', '为塑料化学镀镍做准备的催化剂。', 'محفِّز يهيّئ البلاستيك للنيكل اللاكهربائي.', 'プラスチックを無電解ニッケルに備える触媒。'),
            'anti-tarnish' => $chem('Anti Tarnish', 'Protective dip that keeps copper from tarnishing.', 'Celup pelindung yang mencegah tembaga kusam.', '防止铜变色的保护浸渍液。', 'غمر واقٍ يمنع تبقع النحاس.', '銅の変色を防ぐ保護浸漬液。'),
            'anti-rust-oil' => $chem('Anti Rust Oil', 'Light oil that protects plated parts from rust.', 'Oli tipis yang melindungi benda berlapis dari karat.', '保护镀件防锈的薄油。', 'زيت خفيف يحمي القطع المطلية من الصدأ.', 'めっき品を錆から守る薄い防錆油。'),
            'sealer-finishing' => $chem('Sealer Finishing', 'Final sealer that adds shine and protection.', 'Sealer akhir yang menambah kilau dan perlindungan.', '增加光泽和保护的最终封闭剂。', 'مادة إغلاق نهائية تضيف اللمعان والحماية.', '光沢と保護を加える仕上げシーラー。'),
            'trivalent-chrome-blue' => $chem('Trivalent Chrome Blue', 'Trivalent chrome passivation with a blue finish.', 'Pasivasi krom trivalen dengan hasil biru.', '蓝色三价铬钝化。', 'تخميل كروم ثلاثي التكافؤ بلون أزرق.', '青色の三価クロムパッシベーション。'),
            'trivalent-chrome-yellow' => $chem('Trivalent Chrome Yellow', 'Trivalent chrome passivation with a yellow finish.', 'Pasivasi krom trivalen dengan hasil kuning.', '黄色三价铬钝化。', 'تخميل كروم ثلاثي التكافؤ بلون أصفر.', '黄色の三価クロムパッシベーション。'),
            'trivalent-chrome-black' => $chem('Trivalent Chrome Black', 'Trivalent chrome passivation with a black finish.', 'Pasivasi krom trivalen dengan hasil hitam.', '黑色三价铬钝化。', 'تخميل كروم ثلاثي التكافؤ بلون أسود.', '黒色の三価クロムパッシベーション。'),
            'hydrochloric-acid' => $chem('Hydrochloric Acid (HCl)', 'Acid for pickling and acid electro cleaning.', 'Asam untuk pickling dan electro clean asam.', '用于酸洗和酸性电解清洗的酸。', 'حمض للتنظيف الحمضي والتنظيف الكهربائي الحمضي.', '酸洗と酸性電解洗浄に使う酸。'),
            'sulfuric-acid' => $chem('Sulfuric Acid (H2SO4)', 'Acid for activation and for the anodizing bath.', 'Asam untuk aktivasi dan bak anodizing.', '用于活化和阳极氧化槽的酸。', 'حمض للتنشيط ولحوض الأنودة.', '活性化と陽極酸化槽に使う酸。'),
            'sodium-hydroxide' => $chem('Sodium Hydroxide (NaOH)', 'Caustic soda for etching aluminium.', 'Soda api untuk etching aluminium.', '用于蚀刻铝的烧碱。', 'الصودا الكاوية لحفر الألومنيوم.', 'アルミのエッチングに使う苛性ソーダ。'),
            'nitric-acid' => $chem('Nitric Acid (HNO3)', 'Acid for desmutting aluminium.', 'Asam untuk desmut aluminium.', '用于铝除灰的酸。', 'حمض لإزالة الشوائب عن الألومنيوم.', 'アルミのデスマットに使う酸。'),
            'sodium-bisulfite' => $chem('Sodium Bisulfite', 'Neutralizer for chromic acid residue.', 'Penetral sisa asam kromat.', '中和铬酸残留的中和剂。', 'مُعادِل لبقايا حمض الكروميك.', 'クロム酸の残りを中和する薬剤。'),
            'chromic-acid' => $chem('Chromic Acid Etch', 'Etchant that prepares plastic (ABS) for plating.', 'Larutan etsa yang menyiapkan plastik (ABS) untuk pelapisan.', '为塑料（ABS）电镀做准备的蚀刻液。', 'محلول حفر يهيّئ البلاستيك (ABS) للطلاء.', 'プラスチック（ABS）のめっき前処理用エッチング液。'),
        ];
    }

    /**
     * Sample documents, video, shop links and price of a product, so every part of the product dialog has something to
     * show. Nothing here is real: the document and shop addresses are placeholders. The brands (the products of the
     * sheet and the surface treatments) have all four documents, a video and two shops; the plain chemicals have no
     * brochure and no video (their dialog shows "Request to admin") and one shop.
     *
     * @return array{price: int, links: list<array{label: string, url: string, is_active: bool}>, media: array<string, string>}
     */
    public static function productSample(string $key, string $name, string $slug): array
    {
        $brand = in_array($key, ['ck800-rack', 'ck800-barrel', 'ecozin-540-cpi', 'ecozin-570-cp', 'rt-130', 'palladium-activator', 'trivalent-chrome-blue', 'trivalent-chrome-yellow', 'trivalent-chrome-black'], true);
        $query = rawurlencode($name);

        $media = [];

        foreach ($brand ? Product::DOCUMENTS : ['msds', 'tds', 'coa'] as $kind) {
            $media[$kind] = "https://example.com/samples/{$slug}/{$kind}.pdf";
        }

        if ($brand) {
            $media['video'] = 'https://www.youtube.com/watch?v=aqz-KE-bpKQ';
        }

        $links = [['label' => 'Tokopedia', 'url' => "https://www.tokopedia.com/search?q={$query}", 'is_active' => true]];

        if ($brand) {
            $links[] = ['label' => 'Shopee', 'url' => "https://shopee.co.id/search?keyword={$query}", 'is_active' => true];
        }

        return ['price' => 25000 * (2 + crc32($key) % 39), 'links' => $links, 'media' => $media];
    }

    /**
     * @return list<array{category: string, name: string, descriptions: array<string, string>, steps: list<array<int, string|list<string>>>}>
     */
    public static function processes(): array
    {
        // The sheet lists every rinse bath as its own row (Rinsing 1, Rinsing 2, ...). They are one station repeated, so a run of rinses is one step here ("Rinsing x2 (City Water)"). Both helpers return a one-step list, so they spread into a step list like before.
        $r = fn (int $n, string $water): array => [['Rinsing'.($n > 1 ? " x$n" : '')." ($water)", $water === 'RO Water' ? 'rinse_ro' : 'rinse_city', '-', 'Room']];
        $rc = fn (int $n, string $time): array => [['Rinsing'.($n > 1 ? " x$n" : '').' (RO Water)', 'rinse_ro', $time, 'Room']];
        $citySingle = ['Rinsing (City Water)', 'rinse_city', '-', 'Room'];
        $cityUltra = ['Rinsing & Ultrasonic Rinse (City Water)', 'ultrasonic_rinse', '-', 'Room'];
        $dragRinse = ['Drag Out & Rinsing x4 (RO Water)', 'rinse_ro', '1', 'Room'];
        $degrease = ['Degreasing / Soak Clean', 'soak_clean', '10', '55-60'];
        $alkElectro = ['Alkaline Electro Clean', 'electro_clean', '5', '50-60', '2 A/dm²', '500 A - 12 V PR'];
        $pickling = fn (string $time): array => ['Acid Pickling (HCl)', 'acid_pickling', $time, 'Room', '', '', ['hydrochloric-acid']];
        $activation = ['Activation', 'activation', '1', 'Room'];
        $nickel = fn (string $name, string $time, string $current, string $rect): array => [$name, 'plating_nickel', $time, '50-55', $current, $rect];
        $nickelLayers = [
            // The sheet has two baths each of semi-bright and bright nickel with the same settings, so each pair is one step.
            $nickel('Semi-Bright Nickel 1 & 2', '20', '3-5 A/dm²', '1000 A - 12 V x2'),
            $nickel('High Sulfur Nickel', '4', '3-4 A/dm²', '1000 A - 12 V'),
            $nickel('Bright Nickel 1 & 2', '20', '2-4 A/dm²', '1000 A - 12 V'),
            $nickel('Microporous Nickel', '4', '3-5 A/dm²', '1000 A - 12 V'),
        ];
        $chromeFinish = [
            ['Chrome Decorative', 'plating_chrome', '3', '45-50', '8-15 A/dm²', '2000 A - 12 V'],
            $dragRinse,
        ];
        $rawSteel = [
            ['Loading', 'loading'],
            $degrease,
            ...$r(2, 'City Water'),
            $pickling('5'),
            ...$r(2, 'City Water'),
            $alkElectro,
            $cityUltra,
            ['Activation (H2SO4)', 'activation', '1', 'Room', '', '', ['sulfuric-acid']],
            ...$rc(1, '-'),
        ];

        return [
            ['category' => 'Decorative Plating', 'name' => 'Trilayer Nickel Chrome', 'descriptions' => [
                'en' => 'Steel parts get a three-layer nickel finish and a bright decorative chrome top coat.',
                'id' => 'Benda baja mendapat tiga lapisan nikel dan lapisan atas krom dekoratif yang mengilap.',
                'zh' => '钢制零件镀三层镍，并覆盖光亮的装饰铬面层。',
                'ar' => 'تحصل القطع الفولاذية على ثلاث طبقات من النيكل وطبقة علوية من الكروم الزخرفي اللامع.',
                'ja' => '鋼部品に三層ニッケルめっきを施し、光沢のある装飾クロムで仕上げます。',
            ], 'steps' => [
                ['Loading', 'loading'],
                $degrease,
                ['Electro Clean', 'electro_clean', '5', '55-60', '2 A/dm²', '500 A - 12 V'],
                ...$r(2, 'City Water'),
                ['Acid Electro Clean (HCl)', 'acid_electro_clean', '5', 'Room', '1 A/dm²', '500 A - 12 V', ['hydrochloric-acid']],
                ...$r(2, 'City Water'),
                $alkElectro,
                $cityUltra,
                $activation,
                ...$rc(1, '-'),
                ...$nickelLayers,
                ...$rc(3, '-'),
                ...$chromeFinish,
                ['Ultrasonic Rinse (RO Water)', 'ultrasonic_rinse', '-', 'Room'],
                ['Hot Rinsing (RO Water)', 'hot_rinse', '1', '80'],
                ['Unloading', 'unloading'],
                ['Anti Rust Oil', 'protective_coat', '', '', '', '', ['anti-rust-oil']],
                ['Spin Dry', 'spin_dry'],
            ]],
            ['category' => 'Functional Plating', 'name' => 'Copper Plating (Babbitt)', 'descriptions' => [
                'en' => 'Alkaline copper strike followed by bright acid copper on babbitt bearing parts.',
                'id' => 'Copper strike alkali lalu tembaga asam mengilap pada komponen bantalan babbitt.',
                'zh' => '巴氏合金轴承零件先碱性闪镀铜，再镀光亮酸性铜。',
                'ar' => 'طلاء نحاس قلوي أولي ثم نحاس حمضي لامع على أجزاء محامل الباببت.',
                'ja' => 'バビットメタル軸受部品にアルカリ銅ストライクを施し、続いて光沢酸性銅をめっきします。',
            ], 'steps' => [
                ['Loading', 'loading'],
                ['Soak Clean Low Alkaline', 'soak_clean', '10', '55-60'],
                ['Alkaline Electro Clean', 'electro_clean', '5', '50-60', '2 A/dm²', '500 A - 12 V (cathodic)'],
                ...$r(2, 'City Water'),
                ['Activation Desmut', 'activation', '30 detik', 'Room'],
                ...$rc(1, '-'),
                ['Copper Alkaline', 'plating_copper', '30', 'Room', '1 A/dm²', '1000 A - 12 V x2'],
                ...$rc(2, '-'),
                ['Copper Acid Bright', 'plating_copper', '20', 'Room', '2-4 A/dm²', '1000 A - 12 V'],
                ...$rc(2, '-'),
                ['Anti Tarnish', 'protective_coat', '', '', '', '', ['anti-tarnish']],
                ['Spin Dry', 'spin_dry'],
            ]],
            ['category' => 'Decorative Plating', 'name' => 'Copper Plating (Iron Parts)', 'descriptions' => [
                'en' => 'Iron parts are pickled, struck with copper and built up with bright acid copper.',
                'id' => 'Benda besi di-pickling, di-strike tembaga, lalu ditebalkan dengan tembaga asam mengilap.',
                'zh' => '铁制零件经酸洗、闪镀铜后，再镀光亮酸性铜加厚。',
                'ar' => 'تُنظَّف القطع الحديدية بالحمض ثم تُطلى بنحاس أولي وتُدعَّم بنحاس حمضي لامع.',
                'ja' => '鉄部品を酸洗し、銅ストライクの後、光沢酸性銅で厚みを付けます。',
            ], 'steps' => [
                ['Loading', 'loading'],
                $degrease,
                ...$r(2, 'City Water'),
                $pickling('5'),
                ...$r(2, 'City Water'),
                $alkElectro,
                $citySingle,
                $activation,
                ...$rc(1, '-'),
                ['Copper Strike', 'plating_copper', '2', 'Room', '1 A/dm²', '1000 A - 12 V x2'],
                ...$rc(2, '-'),
                ['Copper Acid Bright', 'plating_copper', '20', 'Room', '2-4 A/dm²', '1000 A - 12 V'],
                ...$rc(2, '-'),
                ['Anti Tarnish', 'protective_coat', '', '', '', '', ['anti-tarnish']],
                ['Spin Dry', 'spin_dry'],
            ]],
            ['category' => 'Functional Plating', 'name' => 'Acid Tin Plating', 'descriptions' => [
                'en' => 'A bright, solderable tin layer for electrical and electronic parts.',
                'id' => 'Lapisan timah terang yang mudah disolder untuk komponen listrik dan elektronik.',
                'zh' => '用于电气电子零件的光亮可焊锡层。',
                'ar' => 'طبقة قصدير لامعة قابلة للّحام للأجزاء الكهربائية والإلكترونية.',
                'ja' => '電気・電子部品向けの、光沢のあるはんだ付け可能なスズめっき。',
            ], 'steps' => [
                ['Loading', 'loading'],
                ['Soak Clean (Acid Base)', 'soak_clean', '10', '55-60'],
                ...$r(2, 'City Water'),
                ['Acid (H2SO4)', 'activation', '25 detik', 'Room', '', '', ['sulfuric-acid']],
                ...$r(2, 'City Water'),
                ['Acid Tin Plating', 'plating_tin', '20', '50-55', '1-2 A/dm²', '500 A - 12 V'],
                ...$rc(2, '1'),
                ['Unloading', 'unloading'],
                ['Anti Tarnish', 'protective_coat', '1', 'Room', '', '', ['anti-tarnish']],
                ['Spin Dry', 'spin_dry'],
            ]],
            ['category' => 'Functional Plating', 'name' => 'Zinc Plating', 'descriptions' => [
                'en' => 'Corrosion protection with alkaline or ammonium chloride zinc, finished with trivalent chrome in blue, yellow or black.',
                'id' => 'Perlindungan korosi dengan seng alkali atau amonium klorida, difinishing krom trivalen biru, kuning, atau hitam.',
                'zh' => '采用碱性或氯化铵体系镀锌防腐，并以蓝色、黄色或黑色三价铬钝化收尾。',
                'ar' => 'حماية من التآكل بالزنك القلوي أو بكلوريد الأمونيوم، وتنتهي بتخميل الكروم الثلاثي بالأزرق أو الأصفر أو الأسود.',
                'ja' => 'アルカリ性または塩化アンモニウム系の亜鉛で防食し、青・黄・黒の三価クロムで仕上げます。',
            ], 'steps' => [
                ['Loading', 'loading'],
                $degrease,
                ['Electro Clean', 'electro_clean', '5', '55-60', '2 A/dm²', '500 A - 12 V'],
                ...$r(2, 'City Water'),
                ['Acid Pickling (HCl)', 'acid_pickling', '5', 'Room', '1 A/dm²', '500 A - 12 V', ['hydrochloric-acid']],
                ...$r(2, 'City Water'),
                $alkElectro,
                $citySingle,
                $activation,
                ...$rc(1, '-'),
                // The sheet lists the rack and barrel brands under the alkaline bath, and the Ecozin brands under a second zinc bath with the same settings.
                ['Zinc Plating (Alkaline Base)', 'plating_zinc', '60', '25-40', '1-4 A/dm²', '1000 A - 12 V x2', ['ck800-rack', 'ck800-barrel']],
                ['Zinc Plating (Ammonium Chloride Base)', 'plating_zinc', '60', '25-40', '1-4 A/dm²', '1000 A - 12 V x2', ['ecozin-540-cpi', 'ecozin-570-cp']],
                ...$rc(3, '-'),
                ['Blue Trivalent', 'passivation_blue', '10 Sec', 'Room', '', '', ['trivalent-chrome-blue']],
                ...$rc(2, '1'),
                ['Yellow Trivalent', 'passivation_yellow', '30 Sec', 'Room', '', '', ['trivalent-chrome-yellow']],
                ...$rc(2, '1'),
                ['Black Trivalent', 'passivation_black', '40 Sec', 'Room', '', '', ['trivalent-chrome-black']],
                ...$rc(2, '1'),
                ['Sealer Finishing', 'protective_coat', '20 Sec', 'Room', '', '', ['sealer-finishing']],
                ['Air Blower', 'drying', '5 Menit', '30-45'],
                ['Spin Dryer (Oven)', 'spin_dry'],
            ]],
            ['category' => 'Anodizing', 'name' => 'Anodizing', 'descriptions' => [
                'en' => 'Aluminium is etched, anodized, dyed and sealed for a hard, colored oxide finish.',
                'id' => 'Aluminium dietsa, dianodisasi, diwarnai, dan disegel untuk hasil oksida keras berwarna.',
                'zh' => '铝材经蚀刻、阳极氧化、染色和封孔，得到坚硬的彩色氧化层。',
                'ar' => 'يُحفَر الألومنيوم ويُؤنوَد ويُصبَغ ويُغلَق للحصول على تشطيب أكسيدي صلب وملوّن.',
                'ja' => 'アルミニウムをエッチング、陽極酸化、着色、封孔し、硬くて色鮮やかな酸化皮膜に仕上げます。',
            ], 'steps' => [
                ['Loading', 'loading'],
                $degrease,
                ...$r(2, 'City Water'),
                ['Etching (NaOH)', 'etching', '5', '55-60', '', '', ['sodium-hydroxide']],
                ...$r(2, 'City Water'),
                ['Desmutting (HNO3)', 'activation', '2', 'Room', '', '', ['nitric-acid']],
                $citySingle,
                $activation,
                ...$rc(1, '-'),
                ['Anodizing', 'anodizing', '10', '20', '1-2 A/dm²', '1000 A - 15 V', ['sulfuric-acid']],
                ...$rc(3, '-'),
                ['Coloring', 'coloring', '1 - 5 min', 'Room'],
                ...$rc(2, '1-2'),
                ['Sealing', 'sealing', '5 - 15 min', '20-90'],
                ...$rc(2, '1'),
                ['Drying', 'drying', '10', '60'],
            ]],
            ['category' => 'Functional Plating', 'name' => 'Hard Chrome', 'descriptions' => [
                'en' => 'A thick chrome layer for shafts, rods and tools that must resist wear.',
                'id' => 'Lapisan krom tebal untuk poros, batang, dan perkakas yang harus tahan aus.',
                'zh' => '用于轴、杆和工具的厚铬层，耐磨损。',
                'ar' => 'طبقة كروم سميكة للأعمدة والقضبان والأدوات التي يجب أن تقاوم البلى.',
                'ja' => '摩耗に耐える必要がある軸・ロッド・工具向けの厚いクロムめっき。',
            ], 'steps' => [
                ['Loading', 'loading'],
                $degrease,
                ...$r(2, 'City Water'),
                $pickling('10'),
                ...$r(2, 'City Water'),
                ['Alkaline Electro Clean', 'electro_clean', '5', '50-60', '1-3 A/dm²', '500 A - 12 V PR'],
                $cityUltra,
                ['Activation Etching Chrome', 'etching', '1 min', 'Room', '5-10 A/dm²', '2000 A - 12 V'],
                ['Hard Chrome', 'plating_hard_chrome', '1 - 5 jam', '45-50', '30-60 A/dm²', '2000 A - 12 V'],
                $dragRinse,
            ]],
            ['category' => 'Decorative Plating', 'name' => 'Plating on Plastic', 'descriptions' => [
                'en' => 'ABS plastic is etched, made conductive with electroless nickel, then plated like metal.',
                'id' => 'Plastik ABS dietsa, dibuat konduktif dengan nikel tanpa listrik, lalu dilapis seperti logam.',
                'zh' => 'ABS塑料经蚀刻、化学镀镍导电化后，像金属一样电镀。',
                'ar' => 'يُحفَر بلاستيك ABS ثم يُجعَل موصلاً بالنيكل اللاكهربائي ثم يُطلى كالمعدن.',
                'ja' => 'ABS樹脂をエッチングし、無電解ニッケルで導電化してから、金属と同様にめっきします。',
            ], 'steps' => [
                ['Loading', 'loading'],
                $degrease,
                ...$r(2, 'City Water'),
                ['Etching (Chromic Acid & Sulfuric Acid)', 'etching', '10', '60-70', '', '', ['chromic-acid']],
                ...$r(2, 'City Water'),
                ['Neutralization (Sodium Bisulfite)', 'neutralization', '5', '50-60', '', '', ['sodium-bisulfite']],
                ...$r(2, 'City Water'),
                ['Palladium Activator', 'catalyst', '5', '30-35', '', '', ['palladium-activator']],
                ...$rc(1, '-'),
                // The sheet repeats "Semi-Bright Nickel 2" here with no settings; it is left out as a copy mistake.
                ['Electroless Nickel for ABS', 'electroless_nickel', '20', '30-35'],
                ...$rc(2, '-'),
                ['Acid Copper Strike', 'plating_copper', '5', 'Room', '1 A/dm²', '1000 A - 12 V'],
                ...$rc(2, '-'),
                ['Acid Copper Bright', 'plating_copper', '15', 'Room', '1 A/dm²', '1000 A - 12 V'],
                ...$rc(2, '-'),
                ...$nickelLayers,
                ...$rc(3, '-'),
                ...$chromeFinish,
                ['Ultrasonic Rinse (RO Water)', 'ultrasonic_rinse', '-', 'Room'],
                ['Hot Rinsing (RO Water)', 'hot_rinse', '1', '80'],
            ]],
            ['category' => 'Functional Plating', 'name' => 'Electroless Nickel on Steel', 'descriptions' => [
                'en' => 'An even nickel-phosphorus layer on steel, deposited without current, then passivated.',
                'id' => 'Lapisan nikel-fosfor yang merata pada baja tanpa arus listrik, lalu dipasivasi.',
                'zh' => '无需通电在钢上沉积均匀的镍磷层，随后钝化。',
                'ar' => 'طبقة نيكل وفوسفور منتظمة على الفولاذ دون تيار كهربائي ثم تُخمَّل.',
                'ja' => '電流を使わず鋼に均一なニッケル・リン層を析出させ、その後パッシベーション処理します。',
            ], 'steps' => [
                ...$rawSteel,
                ['Electroless Nickel 1', 'electroless_nickel', '20 - 60', '90-95'],
                ['Electroless Nickel 2', 'electroless_nickel', '20 - 60', '90-95'],
                ...$rc(2, '1'),
                ['Chrome Passivation', 'passivation_blue', '1', 'Room'],
                ['Spin Dry', 'spin_dry'],
            ]],
            ['category' => 'Phosphating', 'name' => 'Manganese Phosphate', 'descriptions' => [
                'en' => 'A dark crystalline manganese phosphate coating that protects steel and holds oil.',
                'id' => 'Lapisan mangan fosfat berkristal gelap yang melindungi baja dan menahan oli.',
                'zh' => '深色结晶状磷酸锰皮膜，保护钢材并能储油。',
                'ar' => 'طلاء فوسفات منغنيز بلوري داكن يحمي الفولاذ ويحتفظ بالزيت.',
                'ja' => '鋼を保護し油を保持する、暗色で結晶質のリン酸マンガン皮膜。',
            ], 'steps' => [
                ...$rawSteel,
                // The sheet writes the product code "RT-130" in the temperature column, so it is linked as the product of the bath instead.
                ['Manganese Phosphate', 'phosphating', '5', '', '', '', ['rt-130']],
                ...$rc(2, '1'),
                ['Chrome Passivation', 'passivation_blue', '1', 'Room'],
                ['Spin Dry', 'spin_dry'],
            ]],
        ];
    }
}
