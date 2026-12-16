<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;

/**
 * Sample data for the ProcessCatalogSeeder: the thirteen categories of `docs/references/category-processes`, with one
 * process and two products each, in the five landing languages (en, id, zh, ar, ja). Everything except the category
 * names is made up until the client sends the real process flows. A step is `[name, animation, product keys,
 * descriptions]`; without descriptions the sentence of its station is used. Pictures are in `database/seeders/images`.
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
     * @return list<array{name: string, image: string, descriptions: array<string, string>}>
     */
    public static function categories(): array
    {
        return [
            ['name' => 'WWT & WWTP', 'image' => 'wwt-wwtp.jpg', 'descriptions' => ['en' => 'Treatment of plating waste water until it is safe to discharge.', 'id' => 'Pengolahan air limbah pelapisan sampai aman dibuang.', 'zh' => '将电镀废水处理到可安全排放。', 'ar' => 'معالجة مياه صرف الطلاء حتى يصبح تصريفها آمناً.', 'ja' => 'めっき排水を安全に放流できるまで処理します。']],
            ['name' => 'Polishing Process', 'image' => 'polishing-process.jpg', 'descriptions' => ['en' => 'Grinding and buffing that give metal a smooth, shiny surface.', 'id' => 'Gerinda dan buffing yang membuat permukaan logam halus dan berkilau.', 'zh' => '通过打磨和抛光使金属表面光滑发亮。', 'ar' => 'تجليخ وتلميع يمنحان المعدن سطحاً أملس لامعاً.', 'ja' => '研削とバフ研磨で金属表面を滑らかに輝かせます。']],
            ['name' => 'Electroless Nickel', 'image' => 'electroless-nickel.jpg', 'descriptions' => ['en' => 'Nickel deposited without current, with an even thickness on every side.', 'id' => 'Nikel yang diendapkan tanpa arus, tebalnya rata di semua sisi.', 'zh' => '无需电流沉积的镍层，各面厚度均匀。', 'ar' => 'نيكل يترسب دون تيار بسماكة متساوية على كل الجوانب.', 'ja' => '電流を使わず、どの面にも均一な厚さで析出するニッケルです。']],
            ['name' => 'Manganis & Zinc Phosphate', 'image' => 'manganis-zinc-phosphate.jpg', 'descriptions' => ['en' => 'Phosphate coatings that resist rust and reduce friction.', 'id' => 'Lapisan fosfat yang tahan karat dan mengurangi gesekan.', 'zh' => '防锈并减少摩擦的磷化膜。', 'ar' => 'طلاءات فوسفاتية تقاوم الصدأ وتقلل الاحتكاك.', 'ja' => 'さびを防ぎ摩擦を減らすリン酸塩皮膜です。']],
            ['name' => 'Plating on Plastic (POP)', 'image' => 'plating-on-plastic.jpg', 'descriptions' => ['en' => 'A bright metal finish on plastic parts.', 'id' => 'Hasil akhir logam mengilap pada komponen plastik.', 'zh' => '为塑料零件赋予光亮的金属外观。', 'ar' => 'تشطيب معدني لامع على القطع البلاستيكية.', 'ja' => 'プラスチック部品に光沢のある金属仕上げを施します。']],
            ['name' => 'Hard Chrome Process', 'image' => 'hard-chrome-process.jpg', 'descriptions' => ['en' => 'A thick, hard chrome layer for parts that wear.', 'id' => 'Lapisan krom tebal dan keras untuk komponen yang mudah aus.', 'zh' => '用于易磨损零件的厚硬铬层。', 'ar' => 'طبقة كروم سميكة وصلبة للقطع المعرضة للتآكل.', 'ja' => '摩耗する部品向けの厚く硬いクロムめっきです。']],
            ['name' => 'Anodizing Process', 'image' => 'anodizing-process.jpg', 'descriptions' => ['en' => 'An oxide film on aluminium that can be coloured and sealed.', 'id' => 'Lapisan oksida pada aluminium yang bisa diwarnai dan disegel.', 'zh' => '铝表面的氧化膜，可着色和封孔。', 'ar' => 'غشاء أكسيدي على الألومنيوم يمكن تلوينه وإغلاقه.', 'ja' => '着色と封孔ができるアルミニウムの酸化皮膜です。']],
            ['name' => 'Tin Process', 'image' => 'tin-process.jpg', 'descriptions' => ['en' => 'A solderable tin layer for electrical parts.', 'id' => 'Lapisan timah yang mudah disolder untuk komponen listrik.', 'zh' => '用于电气零件的可焊锡层。', 'ar' => 'طبقة قصدير قابلة للّحام للقطع الكهربائية.', 'ja' => '電気部品向けのはんだ付けしやすいスズめっきです。']],
            ['name' => 'Zinc Process', 'image' => 'zinc-process.jpg', 'descriptions' => ['en' => 'Zinc plating that protects steel from rust.', 'id' => 'Lapisan seng yang melindungi baja dari karat.', 'zh' => '保护钢铁免于生锈的镀锌。', 'ar' => 'طلاء زنك يحمي الفولاذ من الصدأ.', 'ja' => '鋼をさびから守る亜鉛めっきです。']],
            ['name' => 'Steel Process', 'image' => 'steel-process.jpg', 'descriptions' => ['en' => 'Surface preparation and protection for steel.', 'id' => 'Persiapan dan perlindungan permukaan baja.', 'zh' => '钢材的表面处理与防护。', 'ar' => 'تحضير أسطح الفولاذ وحمايتها.', 'ja' => '鋼の表面前処理と保護です。']],
            ['name' => 'Copper Process', 'image' => 'copper-process.jpg', 'descriptions' => ['en' => 'Copper layers used as a base or for conductivity.', 'id' => 'Lapisan tembaga sebagai dasar atau penghantar listrik.', 'zh' => '用作底层或导电层的铜镀层。', 'ar' => 'طبقات نحاس تُستخدم كأساس أو للتوصيل.', 'ja' => '下地や導電に使う銅めっきです。']],
            ['name' => 'Nickel Process', 'image' => 'nickel-process.jpg', 'descriptions' => ['en' => 'Bright or satin nickel for looks and protection.', 'id' => 'Nikel mengilap atau satin untuk tampilan dan perlindungan.', 'zh' => '兼顾外观与防护的光亮镍或缎面镍。', 'ar' => 'نيكل لامع أو ساتان للمظهر والحماية.', 'ja' => '外観と保護のための光沢またはサテンニッケルです。']],
            ['name' => 'Chemical Laboratory', 'image' => 'chemical-laboratory.jpg', 'descriptions' => ['en' => 'Testing of baths and coatings so results stay consistent.', 'id' => 'Pengujian larutan dan lapisan agar hasil tetap konsisten.', 'zh' => '检测槽液和镀层，保证结果稳定。', 'ar' => 'فحص المحاليل والطلاءات للحفاظ على ثبات النتائج.', 'ja' => '浴と皮膜を検査し、品質を安定させます。']],
        ];
    }

    /**
     * @return array<string, array{name: string, image: string, brand: bool, descriptions: array<string, string>}>
     */
    public static function products(): array
    {
        return [
            'mp-clearfloc-10' => ['name' => 'MP ClearFloc 10', 'image' => 'wwt-wwtp.jpg', 'brand' => true, 'descriptions' => ['en' => 'Flocculant that gathers fine solids into flocs.', 'id' => 'Flokulan yang menggumpalkan padatan halus.', 'zh' => '将细小固体聚成絮团的絮凝剂。', 'ar' => 'مادة تلبيد تجمع الجسيمات الدقيقة.', 'ja' => '微細な固形物を集める凝集剤。']],
            'mp-ph-balance' => ['name' => 'MP pH Balance', 'image' => 'wwt-wwtp.jpg', 'brand' => false, 'descriptions' => ['en' => 'Neutralizer that brings waste water to a safe pH.', 'id' => 'Penetral yang membawa air limbah ke pH aman.', 'zh' => '将废水调节到安全 pH 的中和剂。', 'ar' => 'مُعادِل يضبط حموضة مياه الصرف إلى مستوى آمن.', 'ja' => '排水を安全な pH に調整する中和剤。']],
            'mp-cut-compound' => ['name' => 'MP Cut Compound', 'image' => 'polishing-process.jpg', 'brand' => true, 'descriptions' => ['en' => 'Cutting compound for removing scratches.', 'id' => 'Kompon potong untuk menghilangkan goresan.', 'zh' => '用于去除划痕的切削抛光膏。', 'ar' => 'معجون قطع لإزالة الخدوش.', 'ja' => '傷を取るための切削研磨剤。']],
            'mp-mirror-wax' => ['name' => 'MP Mirror Wax', 'image' => 'polishing-process.jpg', 'brand' => false, 'descriptions' => ['en' => 'Finishing wax for a mirror shine.', 'id' => 'Wax akhir untuk kilau seperti cermin.', 'zh' => '呈现镜面光泽的精抛蜡。', 'ar' => 'شمع تشطيب يمنح لمعان المرآة.', 'ja' => '鏡面の光沢を出す仕上げワックス。']],
            'mp-en-200-a' => ['name' => 'MP EN-200 A', 'image' => 'electroless-nickel.jpg', 'brand' => true, 'descriptions' => ['en' => 'Make-up solution for the electroless nickel bath.', 'id' => 'Larutan awal untuk bak nikel tanpa listrik.', 'zh' => '化学镀镍槽的开缸液。', 'ar' => 'محلول تحضير لحوض النيكل اللاكهربائي.', 'ja' => '無電解ニッケル浴の建浴液。']],
            'mp-en-200-b' => ['name' => 'MP EN-200 B', 'image' => 'electroless-nickel.jpg', 'brand' => false, 'descriptions' => ['en' => 'Replenisher that keeps the bath stable.', 'id' => 'Penambah yang menjaga bak tetap stabil.', 'zh' => '保持槽液稳定的补充液。', 'ar' => 'مُكمِّل يحافظ على استقرار الحوض.', 'ja' => '浴を安定に保つ補給液。']],
            'mp-phos-mn-30' => ['name' => 'MP Phos Mn-30', 'image' => 'manganis-zinc-phosphate.jpg', 'brand' => true, 'descriptions' => ['en' => 'Manganese phosphate concentrate.', 'id' => 'Konsentrat mangan fosfat.', 'zh' => '磷酸锰浓缩液。', 'ar' => 'مركّز فوسفات المنغنيز.', 'ja' => 'リン酸マンガンの濃縮液。']],
            'mp-phos-zn-40' => ['name' => 'MP Phos Zn-40', 'image' => 'manganis-zinc-phosphate.jpg', 'brand' => false, 'descriptions' => ['en' => 'Zinc phosphate concentrate.', 'id' => 'Konsentrat seng fosfat.', 'zh' => '磷酸锌浓缩液。', 'ar' => 'مركّز فوسفات الزنك.', 'ja' => 'リン酸亜鉛の濃縮液。']],
            'mp-etch-abs' => ['name' => 'MP Etch ABS', 'image' => 'plating-on-plastic.jpg', 'brand' => true, 'descriptions' => ['en' => 'Etchant that roughens ABS so metal can hold.', 'id' => 'Larutan etsa yang membuat ABS bisa dilekati logam.', 'zh' => '粗化 ABS 使金属附着的蚀刻液。', 'ar' => 'محلول حفر يخشّن ABS ليثبت المعدن.', 'ja' => '金属が密着するよう ABS を粗化するエッチング液。']],
            'mp-pd-activator' => ['name' => 'MP Pd Activator', 'image' => 'plating-on-plastic.jpg', 'brand' => false, 'descriptions' => ['en' => 'Catalyst that starts the metal layer on plastic.', 'id' => 'Katalis yang memulai lapisan logam pada plastik.', 'zh' => '使塑料表面开始沉积金属的催化剂。', 'ar' => 'محفِّز يبدأ طبقة المعدن على البلاستيك.', 'ja' => 'プラスチック上の金属析出を始める触媒。']],
            'mp-hardchrome-hc-5' => ['name' => 'MP HardChrome HC-5', 'image' => 'hard-chrome-process.jpg', 'brand' => true, 'descriptions' => ['en' => 'Catalyst for a hard chrome bath.', 'id' => 'Katalis untuk bak krom keras.', 'zh' => '硬铬槽催化剂。', 'ar' => 'محفِّز لحوض الكروم الصلب.', 'ja' => '硬質クロム浴用の触媒。']],
            'mp-mist-control' => ['name' => 'MP Mist Control', 'image' => 'hard-chrome-process.jpg', 'brand' => false, 'descriptions' => ['en' => 'Suppressant that reduces chrome mist.', 'id' => 'Penekan uap yang mengurangi kabut krom.', 'zh' => '减少铬雾的抑雾剂。', 'ar' => 'مانع رذاذ يقلل ضباب الكروم.', 'ja' => 'クロムミストを抑える抑制剤。']],
            'mp-ano-dye-blue' => ['name' => 'MP Ano Dye Blue', 'image' => 'anodizing-process.jpg', 'brand' => true, 'descriptions' => ['en' => 'Dye that gives anodized aluminium a blue colour.', 'id' => 'Pewarna biru untuk aluminium anodize.', 'zh' => '阳极氧化铝用蓝色染料。', 'ar' => 'صبغة زرقاء للألومنيوم المؤنود.', 'ja' => 'アルマイト用の青色染料。']],
            'mp-seal-nf' => ['name' => 'MP Seal NF', 'image' => 'anodizing-process.jpg', 'brand' => false, 'descriptions' => ['en' => 'Sealer that closes the pores of the oxide film.', 'id' => 'Sealer yang menutup pori lapisan oksida.', 'zh' => '封闭氧化膜微孔的封孔剂。', 'ar' => 'مادة تسد مسام الغشاء الأكسيدي.', 'ja' => '酸化皮膜の孔をふさぐ封孔剤。']],
            'mp-tin-bright-70' => ['name' => 'MP Tin Bright 70', 'image' => 'tin-process.jpg', 'brand' => true, 'descriptions' => ['en' => 'Brightener for an acid tin bath.', 'id' => 'Brightener untuk bak timah asam.', 'zh' => '酸性镀锡光亮剂。', 'ar' => 'ملمِّع لحوض القصدير الحمضي.', 'ja' => '酸性スズ浴用の光沢剤。']],
            'mp-tin-guard' => ['name' => 'MP Tin Guard', 'image' => 'tin-process.jpg', 'brand' => false, 'descriptions' => ['en' => 'Stabilizer that keeps the tin bath clear.', 'id' => 'Stabilizer yang menjaga bak timah tetap jernih.', 'zh' => '保持镀锡液澄清的稳定剂。', 'ar' => 'مثبِّت يحافظ على صفاء حوض القصدير.', 'ja' => 'スズ浴を澄んだ状態に保つ安定剤。']],
            'mp-zinc-zn-12' => ['name' => 'MP Zinc ZN-12', 'image' => 'zinc-process.jpg', 'brand' => true, 'descriptions' => ['en' => 'Brightener for an alkaline zinc bath.', 'id' => 'Brightener untuk bak seng alkali.', 'zh' => '碱性镀锌光亮剂。', 'ar' => 'ملمِّع لحوض الزنك القلوي.', 'ja' => 'アルカリ亜鉛浴用の光沢剤。']],
            'mp-passivate-blue' => ['name' => 'MP Passivate Blue', 'image' => 'zinc-process.jpg', 'brand' => false, 'descriptions' => ['en' => 'Trivalent passivation with a blue finish.', 'id' => 'Pasivasi trivalen dengan hasil biru.', 'zh' => '蓝色三价钝化剂。', 'ar' => 'تخميل ثلاثي التكافؤ بلون أزرق.', 'ja' => '青色の三価パッシベーション。']],
            'mp-degrease-d-90' => ['name' => 'MP Degrease D-90', 'image' => 'steel-process.jpg', 'brand' => true, 'descriptions' => ['en' => 'Alkaline degreaser for oily steel.', 'id' => 'Degreaser alkali untuk baja berminyak.', 'zh' => '油污钢件用碱性除油剂。', 'ar' => 'مزيل دهون قلوي للفولاذ الزيتي.', 'ja' => '油の付いた鋼向けのアルカリ脱脂剤。']],
            'mp-rust-shield' => ['name' => 'MP Rust Shield', 'image' => 'steel-process.jpg', 'brand' => false, 'descriptions' => ['en' => 'Thin oil that keeps steel from rusting.', 'id' => 'Oli tipis yang mencegah baja berkarat.', 'zh' => '防止钢材生锈的薄油。', 'ar' => 'زيت خفيف يمنع صدأ الفولاذ.', 'ja' => '鋼のさびを防ぐ薄い油。']],
            'mp-copper-strike' => ['name' => 'MP Copper Strike', 'image' => 'copper-process.jpg', 'brand' => true, 'descriptions' => ['en' => 'Strike solution that helps copper hold on iron.', 'id' => 'Larutan strike agar tembaga melekat pada besi.', 'zh' => '使铜附着于铁的预镀液。', 'ar' => 'محلول أولي يساعد النحاس على الثبات على الحديد.', 'ja' => '鉄への密着を助けるストライク液。']],
            'mp-copper-bright' => ['name' => 'MP Copper Bright', 'image' => 'copper-process.jpg', 'brand' => false, 'descriptions' => ['en' => 'Brightener for an acid copper bath.', 'id' => 'Brightener untuk bak tembaga asam.', 'zh' => '酸性镀铜光亮剂。', 'ar' => 'ملمِّع لحوض النحاس الحمضي.', 'ja' => '酸性銅浴用の光沢剤。']],
            'mp-nickel-bright-55' => ['name' => 'MP Nickel Bright 55', 'image' => 'nickel-process.jpg', 'brand' => true, 'descriptions' => ['en' => 'Brightener for a nickel bath.', 'id' => 'Brightener untuk bak nikel.', 'zh' => '镀镍光亮剂。', 'ar' => 'ملمِّع لحوض النيكل.', 'ja' => 'ニッケル浴用の光沢剤。']],
            'mp-nickel-wetter' => ['name' => 'MP Nickel Wetter', 'image' => 'nickel-process.jpg', 'brand' => false, 'descriptions' => ['en' => 'Wetting agent that prevents pitting.', 'id' => 'Wetting agent yang mencegah bintik lubang.', 'zh' => '防止针孔的润湿剂。', 'ar' => 'عامل ترطيب يمنع التنقّر.', 'ja' => 'ピットを防ぐ湿潤剤。']],
            'mp-test-kit-cr' => ['name' => 'MP Test Kit Cr', 'image' => 'chemical-laboratory.jpg', 'brand' => true, 'descriptions' => ['en' => 'Titration kit for checking a chrome bath.', 'id' => 'Kit titrasi untuk memeriksa bak krom.', 'zh' => '检测铬槽的滴定试剂盒。', 'ar' => 'عدة معايرة لفحص حوض الكروم.', 'ja' => 'クロム浴を調べる滴定キット。']],
            'mp-hull-cell-panel' => ['name' => 'MP Hull Cell Panel', 'image' => 'chemical-laboratory.jpg', 'brand' => false, 'descriptions' => ['en' => 'Brass panels for Hull cell tests.', 'id' => 'Panel kuningan untuk uji Hull cell.', 'zh' => '赫尔槽试验用黄铜片。', 'ar' => 'ألواح نحاس أصفر لاختبار خلية هل.', 'ja' => 'ハルセル試験用の真鍮板。']],
        ];
    }

    /**
     * Placeholder documents, video, shop links and price of a product, so every part of the product dialog has something
     * to show. A brand product has all four documents and two shops; the others have no brochure (their dialog shows
     * "Request to admin") and one shop.
     *
     * @return array{price: int, links: list<array{label: string, url: string, is_active: bool}>, media: array<string, string>}
     */
    public static function productSample(string $key, bool $brand, string $name, string $slug): array
    {
        $query = rawurlencode($name);

        $media = [];

        foreach ($brand ? Product::DOCUMENTS : ['msds', 'tds', 'coa'] as $kind) {
            $media[$kind] = "https://example.com/samples/{$slug}/{$kind}.pdf";
        }

        $media['video'] = 'https://www.youtube.com/watch?v=aqz-KE-bpKQ';

        $links = [['label' => 'Tokopedia', 'url' => "https://www.tokopedia.com/search?q={$query}", 'is_active' => true]];

        if ($brand) {
            $links[] = ['label' => 'Shopee', 'url' => "https://shopee.co.id/search?keyword={$query}", 'is_active' => true];
        }

        return ['price' => 25000 * (2 + crc32($key) % 39), 'links' => $links, 'media' => $media];
    }

    /**
     * @return list<array{category: string, name: string, descriptions: array<string, string>, steps: list<array{0: string, 1: string, 2: list<string>, 3?: array<string, string>}>}>
     */
    public static function processes(): array
    {
        return [
            ['category' => 'WWT & WWTP', 'name' => 'Waste Water Treatment', 'descriptions' => ['en' => 'A sample line that neutralizes, settles and filters plating waste water.', 'id' => 'Alur contoh yang menetralkan, mengendapkan, dan menyaring air limbah pelapisan.', 'zh' => '对电镀废水进行中和、沉淀和过滤的示例流程。', 'ar' => 'خط نموذجي يعادل مياه صرف الطلاء ويرسّبها ويرشّحها.', 'ja' => 'めっき排水を中和・沈殿・ろ過するサンプル工程です。'], 'steps' => [
                ['Waste Collection', 'loading', [], ['en' => 'Waste water from the line is collected in one tank.', 'id' => 'Air limbah dari lini dikumpulkan dalam satu bak.', 'zh' => '生产线废水汇集到一个池中。', 'ar' => 'تُجمع مياه الصرف من الخط في خزان واحد.', 'ja' => 'ラインの排水を一つの槽に集めます。']],
                ['pH Neutralization', 'neutralization', ['mp-ph-balance'], ['en' => 'The pH is adjusted so metals can separate.', 'id' => 'pH disesuaikan agar logam bisa dipisahkan.', 'zh' => '调节 pH，使金属得以分离。', 'ar' => 'يُضبط الأس الهيدروجيني ليسهل فصل المعادن.', 'ja' => '金属が分離できるように pH を調整します。']],
                ['Coagulation & Flocculation', 'catalyst', ['mp-clearfloc-10'], ['en' => 'Fine particles are gathered into larger flocs.', 'id' => 'Partikel halus digumpalkan menjadi flok yang lebih besar.', 'zh' => '细小颗粒聚集成较大的絮团。', 'ar' => 'تتجمع الجسيمات الدقيقة في كتل أكبر.', 'ja' => '微粒子を大きなフロックにまとめます。']],
                ['Sedimentation', 'soak_clean', [], ['en' => 'The flocs settle to the bottom of the tank.', 'id' => 'Flok mengendap di dasar bak.', 'zh' => '絮团沉到池底。', 'ar' => 'تترسب الكتل في قاع الخزان.', 'ja' => 'フロックを槽の底に沈めます。']],
                ['Filtration', 'rinse_city', [], ['en' => 'Clear water passes through a filter before discharge.', 'id' => 'Air jernih disaring sebelum dibuang.', 'zh' => '清水在排放前经过过滤。', 'ar' => 'يمر الماء الصافي عبر مرشّح قبل تصريفه.', 'ja' => '上澄み水をろ過してから放流します。']],
                ['Sludge Drying', 'drying', [], ['en' => 'The sludge is dried and packed for disposal.', 'id' => 'Lumpur dikeringkan lalu dikemas untuk dibuang.', 'zh' => '污泥干燥后打包处置。', 'ar' => 'تُجفَّف الحمأة وتُعبَّأ للتخلص منها.', 'ja' => '汚泥を乾燥させ、処分用に梱包します。']],
            ]],
            ['category' => 'Polishing Process', 'name' => 'Mirror Polishing', 'descriptions' => ['en' => 'A sample polishing line from rough grinding to a mirror finish.', 'id' => 'Alur poles contoh dari gerinda kasar sampai mengilap seperti cermin.', 'zh' => '从粗磨到镜面效果的示例抛光流程。', 'ar' => 'خط تلميع نموذجي من التجليخ الخشن إلى لمعان المرآة.', 'ja' => '粗研削から鏡面仕上げまでのサンプル研磨工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Rough Grinding', 'spin_dry', [], ['en' => 'A coarse wheel removes burrs and deep marks.', 'id' => 'Roda kasar menghilangkan burr dan goresan dalam.', 'zh' => '粗砂轮去除毛刺和深痕。', 'ar' => 'تزيل عجلة خشنة النتوءات والعلامات العميقة.', 'ja' => '粗い砥石でバリや深い傷を取ります。']],
                ['Sisal Buffing', 'spin_dry', ['mp-cut-compound'], ['en' => 'A sisal wheel with compound smooths the surface.', 'id' => 'Roda sisal dengan kompon menghaluskan permukaan.', 'zh' => '剑麻轮配合抛光膏使表面平整。', 'ar' => 'تنعّم عجلة السيزال مع المعجون السطح.', 'ja' => 'サイザルバフと研磨剤で表面を整えます。']],
                ['Mirror Buffing', 'spin_dry', ['mp-mirror-wax'], ['en' => 'A soft wheel brings out the mirror shine.', 'id' => 'Roda lembut memunculkan kilau cermin.', 'zh' => '软布轮抛出镜面光泽。', 'ar' => 'تُبرز عجلة ناعمة لمعان المرآة.', 'ja' => '柔らかいバフで鏡面の光沢を出します。']],
                ['Ultrasonic Cleaning', 'ultrasonic_rinse', []],
                ['Drying', 'drying', []],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Electroless Nickel', 'name' => 'Electroless Nickel Plating', 'descriptions' => ['en' => 'A sample electroless nickel line for precision parts.', 'id' => 'Alur nikel tanpa listrik contoh untuk komponen presisi.', 'zh' => '用于精密零件的化学镀镍示例流程。', 'ar' => 'خط نيكل لاكهربائي نموذجي للقطع الدقيقة.', 'ja' => '精密部品向けの無電解ニッケルのサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Degreasing', 'soak_clean', []],
                ['Activation', 'activation', []],
                ['Rinsing (RO Water)', 'rinse_ro', []],
                ['Electroless Nickel Bath', 'electroless_nickel', ['mp-en-200-a', 'mp-en-200-b']],
                ['Hot Rinsing', 'hot_rinse', []],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Manganis & Zinc Phosphate', 'name' => 'Manganese & Zinc Phosphating', 'descriptions' => ['en' => 'A sample phosphating line for steel parts.', 'id' => 'Alur fosfat contoh untuk komponen baja.', 'zh' => '钢件磷化示例流程。', 'ar' => 'خط فسفتة نموذجي للقطع الفولاذية.', 'ja' => '鋼部品のリン酸塩処理のサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Degreasing', 'soak_clean', []],
                ['Acid Pickling', 'acid_pickling', []],
                ['Rinsing (City Water)', 'rinse_city', []],
                ['Phosphating Bath', 'phosphating', ['mp-phos-mn-30', 'mp-phos-zn-40']],
                ['Anti Rust Coating', 'protective_coat', []],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Plating on Plastic (POP)', 'name' => 'ABS Chrome Plating', 'descriptions' => ['en' => 'A sample line that etches ABS plastic and plates it with chrome.', 'id' => 'Alur contoh yang mengetsa plastik ABS lalu melapisinya dengan krom.', 'zh' => '蚀刻 ABS 塑料后镀铬的示例流程。', 'ar' => 'خط نموذجي يحفر بلاستيك ABS ثم يطليه بالكروم.', 'ja' => 'ABS 樹脂をエッチングしてクロムめっきするサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Etching', 'etching', ['mp-etch-abs']],
                ['Neutralization', 'neutralization', []],
                ['Catalyst', 'catalyst', ['mp-pd-activator']],
                ['Electroless Nickel', 'electroless_nickel', []],
                ['Chrome Plating', 'plating_chrome', []],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Hard Chrome Process', 'name' => 'Hard Chrome Plating', 'descriptions' => ['en' => 'A sample hard chrome line for shafts and rollers.', 'id' => 'Alur krom keras contoh untuk as dan rol.', 'zh' => '轴和辊的硬铬示例流程。', 'ar' => 'خط كروم صلب نموذجي للأعمدة والأسطوانات.', 'ja' => 'シャフトやロール向けの硬質クロムのサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Degreasing', 'soak_clean', []],
                ['Activation', 'activation', []],
                ['Hard Chrome Bath', 'plating_hard_chrome', ['mp-hardchrome-hc-5', 'mp-mist-control']],
                ['Rinsing (City Water)', 'rinse_city', []],
                ['Drying', 'drying', []],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Anodizing Process', 'name' => 'Color Anodizing', 'descriptions' => ['en' => 'A sample line that anodizes, colours and seals aluminium.', 'id' => 'Alur contoh yang meng-anodize, mewarnai, dan menyegel aluminium.', 'zh' => '铝件阳极氧化、着色和封孔的示例流程。', 'ar' => 'خط نموذجي لأنودة الألومنيوم وتلوينه وإغلاقه.', 'ja' => 'アルミを陽極酸化し、着色して封孔するサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Etching', 'etching', []],
                ['Rinsing (City Water)', 'rinse_city', []],
                ['Anodizing Bath', 'anodizing', []],
                ['Coloring', 'coloring', ['mp-ano-dye-blue']],
                ['Sealing', 'sealing', ['mp-seal-nf']],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Tin Process', 'name' => 'Bright Tin Plating', 'descriptions' => ['en' => 'A sample bright tin line for connectors and terminals.', 'id' => 'Alur timah mengilap contoh untuk konektor dan terminal.', 'zh' => '连接器和端子的光亮镀锡示例流程。', 'ar' => 'خط قصدير لامع نموذجي للموصلات والأطراف.', 'ja' => 'コネクタや端子向けの光沢スズのサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Degreasing', 'soak_clean', []],
                ['Activation', 'activation', []],
                ['Tin Plating Bath', 'plating_tin', ['mp-tin-bright-70', 'mp-tin-guard']],
                ['Rinsing (RO Water)', 'rinse_ro', []],
                ['Drying', 'drying', []],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Zinc Process', 'name' => 'Zinc Plating with Passivation', 'descriptions' => ['en' => 'A sample zinc line finished with blue passivation.', 'id' => 'Alur seng contoh dengan hasil akhir pasivasi biru.', 'zh' => '以蓝色钝化收尾的镀锌示例流程。', 'ar' => 'خط زنك نموذجي ينتهي بتخميل أزرق.', 'ja' => '青色クロメートで仕上げる亜鉛のサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Degreasing', 'soak_clean', []],
                ['Acid Pickling', 'acid_pickling', []],
                ['Zinc Plating Bath', 'plating_zinc', ['mp-zinc-zn-12']],
                ['Rinsing (City Water)', 'rinse_city', []],
                ['Blue Passivation', 'passivation_blue', ['mp-passivate-blue']],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Steel Process', 'name' => 'Steel Surface Preparation', 'descriptions' => ['en' => 'A sample line that cleans, pickles and protects steel.', 'id' => 'Alur contoh yang membersihkan, pickling, dan melindungi baja.', 'zh' => '钢材除油、酸洗和防护的示例流程。', 'ar' => 'خط نموذجي لتنظيف الفولاذ ومعالجته بالحمض وحمايته.', 'ja' => '鋼を脱脂・酸洗して保護するサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Degreasing', 'soak_clean', ['mp-degrease-d-90']],
                ['Electro Cleaning', 'electro_clean', []],
                ['Acid Pickling', 'acid_pickling', []],
                ['Rinsing (City Water)', 'rinse_city', []],
                ['Anti Rust Coating', 'protective_coat', ['mp-rust-shield']],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Copper Process', 'name' => 'Bright Acid Copper Plating', 'descriptions' => ['en' => 'A sample copper line for rollers and iron parts.', 'id' => 'Alur tembaga contoh untuk rol dan komponen besi.', 'zh' => '辊筒和铁件的镀铜示例流程。', 'ar' => 'خط نحاس نموذجي للأسطوانات والقطع الحديدية.', 'ja' => 'ロールや鉄部品向けの銅めっきサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Degreasing', 'soak_clean', []],
                ['Copper Strike', 'plating_copper', ['mp-copper-strike']],
                ['Rinsing (RO Water)', 'rinse_ro', []],
                ['Acid Copper Bath', 'plating_copper', ['mp-copper-bright']],
                ['Drying', 'drying', []],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Nickel Process', 'name' => 'Bright Nickel Plating', 'descriptions' => ['en' => 'A sample nickel line from cleaning to a bright finish.', 'id' => 'Alur nikel contoh dari pembersihan sampai hasil mengilap.', 'zh' => '从清洗到光亮成品的镀镍示例流程。', 'ar' => 'خط نيكل نموذجي من التنظيف إلى اللمعان.', 'ja' => '洗浄から光沢仕上げまでのニッケルのサンプル工程です。'], 'steps' => [
                ['Loading', 'loading', []],
                ['Degreasing', 'soak_clean', []],
                ['Activation', 'activation', []],
                ['Nickel Plating Bath', 'plating_nickel', ['mp-nickel-bright-55', 'mp-nickel-wetter']],
                ['Rinsing (RO Water)', 'rinse_ro', []],
                ['Drying', 'drying', []],
                ['Unloading', 'unloading', []],
            ]],
            ['category' => 'Chemical Laboratory', 'name' => 'Bath Analysis', 'descriptions' => ['en' => 'A sample laboratory flow from a bath sample to its report.', 'id' => 'Alur laboratorium contoh dari sampel larutan sampai laporan.', 'zh' => '从槽液取样到出具报告的示例流程。', 'ar' => 'مسار مختبري نموذجي من عيّنة الحوض إلى التقرير.', 'ja' => '浴の採取から報告書までのサンプル手順です。'], 'steps' => [
                ['Sample Intake', 'loading', [], ['en' => 'The bath sample is labelled and recorded.', 'id' => 'Sampel larutan diberi label dan dicatat.', 'zh' => '为槽液样品贴标签并登记。', 'ar' => 'تُوسَم عيّنة الحوض وتُسجَّل.', 'ja' => '浴の試料にラベルを付けて記録します。']],
                ['Titration Analysis', 'catalyst', ['mp-test-kit-cr'], ['en' => 'The main components of the bath are measured.', 'id' => 'Kandungan utama larutan diukur.', 'zh' => '测定槽液的主要成分。', 'ar' => 'تُقاس المكوّنات الرئيسية للمحلول.', 'ja' => '浴の主成分を測定します。']],
                ['Hull Cell Test', 'plating_nickel', ['mp-hull-cell-panel'], ['en' => 'A test panel shows how the bath plates.', 'id' => 'Panel uji menunjukkan kualitas pelapisan larutan.', 'zh' => '试片显示槽液的镀覆状态。', 'ar' => 'تُظهر لوحة الاختبار أداء المحلول في الطلاء.', 'ja' => '試験片で浴のめっき状態を確認します。']],
                ['Coating Inspection', 'drying', [], ['en' => 'Thickness and appearance of the coating are checked.', 'id' => 'Ketebalan dan tampilan lapisan diperiksa.', 'zh' => '检查镀层的厚度和外观。', 'ar' => 'تُفحص سماكة الطلاء ومظهره.', 'ja' => '皮膜の厚さと外観を検査します。']],
                ['Report', 'unloading', [], ['en' => 'The results and advice are sent to the customer.', 'id' => 'Hasil dan saran dikirim ke pelanggan.', 'zh' => '将结果和建议发送给客户。', 'ar' => 'تُرسل النتائج والتوصيات إلى العميل.', 'ja' => '結果と助言をお客様に送ります。']],
            ]],
        ];
    }
}
