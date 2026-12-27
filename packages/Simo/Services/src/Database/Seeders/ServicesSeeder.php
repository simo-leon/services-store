<?php

namespace Simo\Services\Database\Seeders;

use Illuminate\Database\Seeder;
use Simo\Services\Models\Service;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = $this->services();

        foreach ($services as $index => $service) {
            Service::updateOrCreate(
                ['code' => $service['code']],
                array_merge($service, ['sort_order' => $index + 1])
            );
        }

        // No prune-delete here on purpose: re-running the installer
        // must never silently delete a service that was added outside
        // the seeder (direct DB edit or a future admin create). A
        // service that should disappear is deactivated in the admin.
    }

    private function services(): array
    {
        return [
            [
                'code' => 'ELEC-DIAG',
                'category' => 'electricite',
                'slug' => 'diagnostic-electrique',
                'price_from' => 100,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Diagnostic électrique + déplacement',
                    'ar' => 'تشخيص كهربائي + التنقل',
                    'en' => 'Electrical diagnosis + travel',
                ],
                'description' => [
                    'fr' => 'On identifie la panne chez vous : disjoncteur qui saute, coupure partielle, prise qui ne fonctionne plus. Le diagnostic est déduit du prix si les travaux sont faits le jour même.',
                    'ar' => 'نحدد سبب العطل في منزلك: قاطع يفصل، انقطاع جزئي، مقبس لا يعمل. ثمن التشخيص يخصم من ثمن الأشغال إذا تمت في نفس اليوم.',
                    'en' => 'We find the fault at your home: tripping breaker, partial outage, dead socket. The diagnosis fee is deducted if the work is done the same day.',
                ],
                'note' => [
                    'fr' => 'Main-d’œuvre uniquement. Le diagnostic est déduit si les travaux sont faits le jour même.',
                    'ar' => 'اليد العاملة فقط. ثمن التشخيص يخصم إذا تمت الأشغال في نفس اليوم.',
                    'en' => 'Labour only. The diagnosis fee is deducted if the work is done the same day.',
                ],
            ],
            [
                'code' => 'ELEC-PANNE',
                'category' => 'electricite',
                'slug' => 'reparation-panne-electrique',
                'price_from' => 150,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Recherche de panne / court-circuit',
                    'ar' => 'البحث عن العطل / تماس كهربائي',
                    'en' => 'Fault finding / short-circuit',
                ],
                'description' => [
                    'fr' => 'Coupure inexpliquÃ©e, disjoncteur qui saute sans arrÃªt, odeur de brÃ»lÃ© : on localise le court-circuit et on sÃ©curise l’installation avant de rÃ©parer.',
                    'ar' => 'انقطاع غير مفهوم، قاطع يفصل باستمرار، رائحة احتراق: نحدد مكان التماس ونؤمن التركيب قبل الإصلاح.',
                    'en' => 'Unexplained outage, breaker tripping constantly, burning smell: we locate the short-circuit and make the installation safe before repairing.',
                ],
                'note' => [
                    'fr' => 'Selon complexité et nombre de points.',
                    'ar' => 'حسب التعقيد وعدد النقاط.',
                    'en' => 'Depending on complexity and number of points.',
                ],
            ],
            [
                'code' => 'ELEC-PRISE',
                'category' => 'electricite',
                'slug' => 'pose-prise-interrupteur',
                'price_from' => 50,
                'unit' => 'point',
                'name' => [
                    'fr' => 'Remplacement prise / interrupteur',
                    'ar' => 'استبدال مقبس / مفتاح كهربائي',
                    'en' => 'Socket / switch replacement',
                ],
                'description' => [
                    'fr' => 'Prise cassée, interrupteur qui ne répond plus, prise qui chauffe : remplacement propre et sécurisé, avec test avant de partir.',
                    'ar' => 'مقبس مكسور، مفتاح لا يستجيب، مقبس يسخن: استبدال نظيف وآمن مع اختبار قبل المغادرة.',
                    'en' => 'Broken socket, unresponsive switch, overheating socket: clean, safe replacement, tested before we leave.',
                ],
                'note' => [
                    'fr' => 'Main-d’Åuvre uniquement â matÃ©riel Ã  part ou dans le devis.',
                    'ar' => 'اليد العاملة فقط — المواد منفصلة أو ضمن عرض السعر.',
                    'en' => 'Labour only — materials separate or included in the quote.',
                ],
            ],
            [
                'code' => 'ELEC-POINT',
                'category' => 'electricite',
                'slug' => 'nouveau-point-electrique',
                'price_from' => 120,
                'unit' => 'point',
                'name' => [
                    'fr' => 'Nouveau point électrique (prise / lumière)',
                    'ar' => 'نقطة كهربائية جديدة (مقبس / إضاءة)',
                    'en' => 'New electrical point (socket / light)',
                ],
                'description' => [
                    'fr' => 'Une prise en plus dans le salon, un point lumineux dans la chambre : câble en goulotte ou encastré selon votre accord.',
                    'ar' => 'مقبس إضافي في الصالون، أو نقطة إضاءة في الغرفة: كابل في مجرى ظاهر أو مدمج حسب اتفاقك.',
                    'en' => 'An extra socket in the living room, a light point in the bedroom: cable in trunking or chased in, as agreed with you.',
                ],
                'note' => [
                    'fr' => 'Câble en goulotte ou encastré selon accord.',
                    'ar' => 'كابل في مجرى ظاهر أو مدمج حسب الاتفاق.',
                    'en' => 'Cable in trunking or chased in, as agreed.',
                ],
            ],
            [
                'code' => 'ELEC-SPOT',
                'category' => 'electricite',
                'slug' => 'installation-spot-led',
                'price_from' => 60,
                'unit' => 'spot',
                'name' => [
                    'fr' => 'Spot LED encastré',
                    'ar' => 'سبوت LED مدمج',
                    'en' => 'Recessed LED spotlight',
                ],
                'description' => [
                    'fr' => 'Spots LED encastrés dans le plafond du salon ou de la cuisine : perçage, pose et raccordement, lumière blanche ou chaude au choix.',
                    'ar' => 'سبوتات LED مدمجة في سقف الصالون أو المطبخ: ثقب وتركيب وتوصيل، بإضاءة بيضاء أو دافئة حسب اختيارك.',
                    'en' => 'Recessed LED spotlights in the living-room or kitchen ceiling: drilling, fitting and wiring, warm or cool white as you like.',
                ],
                'note' => [
                    'fr' => 'Perçage + pose + raccordement — à partir de 4 spots.',
                    'ar' => 'ثقب + تركيب + توصيل — ابتداء من 4 سبوتات.',
                    'en' => 'Drilling + fitting + wiring — from 4 spotlights.',
                ],
            ],
            [
                'code' => 'ELEC-LUSTRE',
                'category' => 'electricite',
                'slug' => 'pose-lustre-applique',
                'price_from' => 100,
                'unit' => 'piece',
                'name' => [
                    'fr' => 'Lustre / applique / ventilateur de plafond',
                    'ar' => 'ثريا / مصباح جداري / مروحة سقف',
                    'en' => 'Chandelier / wall light / ceiling fan',
                ],
                'description' => [
                    'fr' => 'Pose sécurisée de votre lustre, applique ou ventilateur de plafond, même en hauteur, avec une fixation adaptée au poids.',
                    'ar' => 'تركيب آمن للثريا أو المصباح الجداري أو مروحة السقف، حتى في الأماكن المرتفعة، مع تثبيت مناسب للوزن.',
                    'en' => 'Safe fitting of your chandelier, wall light or ceiling fan, even up high, with fixings matched to the weight.',
                ],
                'note' => [
                    'fr' => 'Selon le poids et la hauteur, prix exact dans le devis écrit gratuit.',
                    'ar' => 'حسب الوزن والارتفاع، والثمن الدقيق في عرض السعر المكتوب المجاني.',
                    'en' => 'Depending on weight and height, exact price in the free written quote.',
                ],
            ],
            [
                'code' => 'ELEC-RUBAN',
                'category' => 'electricite',
                'slug' => 'ruban-led-salon',
                'price_from' => 80,
                'unit' => 'ml',
                'name' => [
                    'fr' => 'Ruban LED caché (salon / meuble TV)',
                    'ar' => 'شريط LED مخفي (صالون / وحدة تلفاز)',
                    'en' => 'Hidden LED strip (living room / TV unit)',
                ],
                'description' => [
                    'fr' => 'Un ruban LED caché derrière le meuble TV ou dans les niches du salon : une lumière douce, avec alimentation et commande.',
                    'ar' => 'شريط LED مخفي خلف وحدة التلفاز أو في تجاويف الصالون: إضاءة ناعمة، مع مصدر طاقة وجهاز تحكم.',
                    'en' => 'An LED strip hidden behind the TV unit or in the living-room niches: soft light, with power supply and remote.',
                ],
                'note' => [
                    'fr' => 'Avec alimentation et commande.',
                    'ar' => 'مع مصدر طاقة وجهاز تحكم.',
                    'en' => 'With power supply and remote.',
                ],
            ],
            [
                'code' => 'ELEC-TABLEAU-ORG',
                'category' => 'electricite',
                'slug' => 'organisation-tableau-electrique',
                'price_from' => 400,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Tableau électrique — organisation / disjoncteurs',
                    'ar' => 'لوحة كهربائية — تنظيم / قواطع',
                    'en' => 'Electrical panel — tidy-up / breakers',
                ],
                'description' => [
                    'fr' => 'Tableau en désordre, disjoncteurs sans étiquettes, fils emmêlés : on réorganise, on étiquette et on remplace les disjoncteurs fatigués.',
                    'ar' => 'لوحة فوضوية، قواطع بدون تسميات، أسلاك متشابكة: نعيد التنظيم ونضع التسميات ونستبدل القواطع التالفة.',
                    'en' => 'Messy panel, unlabelled breakers, tangled wires: we reorganise, label everything and replace tired breakers.',
                ],
                'note' => [
                    'fr' => 'Main-d’Åuvre â matÃ©riel selon nombre et type.',
                    'ar' => 'اليد العاملة — المواد حسب العدد والنوع.',
                    'en' => 'Labour — materials depending on number and type.',
                ],
            ],
            [
                'code' => 'ELEC-TABLEAU-NEUF',
                'category' => 'electricite',
                'slug' => 'renovation-tableau-electrique',
                'price_from' => 800,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Tableau électrique — rénovation complète',
                    'ar' => 'لوحة كهربائية — تجديد كامل',
                    'en' => 'Electrical panel — full renovation',
                ],
                'description' => [
                    'fr' => 'Ancien tableau dangereux ou trop petit : rénovation complète avec disjoncteurs neufs et différentiel, après visite et devis détaillé.',
                    'ar' => 'لوحة قديمة خطيرة أو صغيرة جدا: تجديد كامل بقواطع جديدة وقاطع تفاضلي، بعد زيارة وعرض سعر مفصل.',
                    'en' => 'Old unsafe or undersized panel: full renovation with new breakers and RCD, after a visit and a detailed quote.',
                ],
                'note' => [
                    'fr' => 'Après visite — devis détaillé obligatoire.',
                    'ar' => 'بعد الزيارة — عرض سعر مفصل إجباري.',
                    'en' => 'After a visit — detailed quote required.',
                ],
            ],
            [
                'code' => 'ELEC-DIFF',
                'category' => 'electricite',
                'slug' => 'disjoncteur-differentiel',
                'price_from' => 250,
                'unit' => 'piece',
                'name' => [
                    'fr' => 'Disjoncteur différentiel',
                    'ar' => 'قاطع تفاضلي',
                    'en' => 'Residual current breaker (RCD)',
                ],
                'description' => [
                    'fr' => 'Le diffÃ©rentiel protÃ¨ge votre famille contre l’Ã©lectrocution : recommandÃ© pour chaque ancienne maison qui n’en a pas.',
                    'ar' => 'القاطع التفاضلي يحمي عائلتك من الصعق الكهربائي: ينصح به لكل منزل قديم لا يتوفر عليه.',
                    'en' => 'The RCD protects your family against electric shock: recommended for every old house that does not have one.',
                ],
                'note' => [
                    'fr' => 'Recommandé pour chaque ancienne maison.',
                    'ar' => 'ينصح به لكل منزل قديم.',
                    'en' => 'Recommended for every old house.',
                ],
            ],
            [
                'code' => 'MDF-TV',
                'category' => 'mdf',
                'slug' => 'meuble-tv-sur-mesure',
                'price_from' => 2500,
                'unit' => 'piece',
                'name' => [
                    'fr' => 'Meuble TV sur mesure',
                    'ar' => 'وحدة تلفاز حسب الطلب',
                    'en' => 'Made-to-measure TV unit',
                ],
                'description' => [
                    'fr' => 'Meuble TV en MDF découpé aux mesures exactes de votre mur : niches, LED cachée, passages de câbles invisibles.',
                    'ar' => 'وحدة تلفاز من MDF مقطوعة حسب مقاسات حائطك بالضبط: تجاويف، LED مخفي، وممرات كابلات غير مرئية.',
                    'en' => 'MDF TV unit cut to your wall’s exact measurements: niches, hidden LED, invisible cable runs.',
                ],
                'note' => [
                    'fr' => 'Selon longueur et finition — le plus demandé avec le salon.',
                    'ar' => 'حسب الطول والتشطيب — الأكثر طلبا مع الصالون.',
                    'en' => 'Depending on length and finish — most requested with the living room.',
                ],
            ],
            [
                'code' => 'MDF-HAB',
                'category' => 'mdf',
                'slug' => 'habillage-mural-mdf',
                'price_from' => 900,
                'unit' => 'ml',
                'name' => [
                    'fr' => 'Habillage mural MDF (panneaux / tasseaux)',
                    'ar' => 'تكسية جدارية MDF (ألواح / شرائح)',
                    'en' => 'MDF wall cladding (panels / slats)',
                ],
                'description' => [
                    'fr' => 'Un mur habillÃ© en MDF derriÃ¨re la TV ou Ã  l’entrÃ©e : panneaux ou tasseaux, avec ou sans LED, pour un salon qui a du caractÃ¨re.',
                    'ar' => 'جدار مكسو بـ MDF خلف التلفاز أو في المدخل: ألواح أو شرائح، مع LED أو بدونه، لصالون بطابع خاص.',
                    'en' => 'A wall dressed in MDF behind the TV or at the entrance: panels or slats, with or without LED, for a living room with character.',
                ],
                'note' => [
                    'fr' => 'DerriÃ¨re la TV ou Ã  l’entrÃ©e.',
                    'ar' => 'خلف التلفاز أو في المدخل.',
                    'en' => 'Behind the TV or at the entrance.',
                ],
            ],
            [
                'code' => 'MDF-PLACARD',
                'category' => 'mdf',
                'slug' => 'placard-sur-mesure',
                'price_from' => 2200,
                'unit' => 'm2',
                'name' => [
                    'fr' => 'Placard de chambre sur mesure',
                    'ar' => 'خزانة غرفة حسب الطلب (بلاكار)',
                    'en' => 'Made-to-measure bedroom wardrobe',
                ],
                'description' => [
                    'fr' => 'Placard en mÃ©laminÃ©, portes battantes, amÃ©nagÃ© Ã  l’intÃ©rieur selon vos vÃªtements : penderie, Ã©tagÃ¨res, tiroirs.',
                    'ar' => 'خزانة من الميلامين، أبواب تقليدية، مجهزة من الداخل حسب ملابسك: علاقة، رفوف، أدراج.',
                    'en' => 'Melamine wardrobe with hinged doors, fitted inside to your clothes: hanging rail, shelves, drawers.',
                ],
                'note' => [
                    'fr' => 'Mélaminé — laqué plus cher.',
                    'ar' => 'ميلامين — اللك أغلى.',
                    'en' => 'Melamine — lacquered costs more.',
                ],
            ],
            [
                'code' => 'MDF-DRESSING',
                'category' => 'mdf',
                'slug' => 'dressing-sur-mesure',
                'price_from' => 2800,
                'unit' => 'm2',
                'name' => [
                    'fr' => 'Dressing sur mesure',
                    'ar' => 'دريسينغ حسب الطلب',
                    'en' => 'Made-to-measure dressing room',
                ],
                'description' => [
                    'fr' => 'Un dressing pensé pour vous : penderie, tiroirs, miroir, éclairage LED — chaque centimètre est utilisé.',
                    'ar' => 'دريسينغ مصمم لك: علاقة، أدراج، مرآة، إضاءة LED — كل سنتيمتر مستغل.',
                    'en' => 'A dressing room designed for you: hanging rail, drawers, mirror, LED lighting — every centimetre used.',
                ],
                'note' => [
                    'fr' => 'Selon aménagement intérieur et accessoires.',
                    'ar' => 'حسب التجهيز الداخلي والإكسسوارات.',
                    'en' => 'Depending on interior layout and accessories.',
                ],
            ],
            [
                'code' => 'MDF-BIBLIO',
                'category' => 'mdf',
                'slug' => 'bibliotheque-sur-mesure',
                'price_from' => 1800,
                'unit' => 'piece',
                'name' => [
                    'fr' => 'Bibliothèque / étagères sur mesure',
                    'ar' => 'مكتبة / رفوف حسب الطلب',
                    'en' => 'Made-to-measure bookcase / shelves',
                ],
                'description' => [
                    'fr' => 'Bibliothèque ou étagères en MDF, droites ou en angle, pour le salon ou le bureau.',
                    'ar' => 'مكتبة أو رفوف من MDF، مستقيمة أو زاوية، للصالون أو المكتب.',
                    'en' => 'MDF bookcase or shelves, straight or corner, for the living room or office.',
                ],
                'note' => [
                    'fr' => 'Selon dimensions et nombre de cases.',
                    'ar' => 'حسب الأبعاد وعدد الخانات.',
                    'en' => 'Depending on dimensions and number of compartments.',
                ],
            ],
            [
                'code' => 'MDF-ENTREE',
                'category' => 'mdf',
                'slug' => 'meuble-entree-sur-mesure',
                'price_from' => 1500,
                'unit' => 'piece',
                'name' => [
                    'fr' => 'Meuble d’entrÃ©e / meuble Ã  chaussures',
                    'ar' => 'وحدة مدخل / خزانة أحذية',
                    'en' => 'Entrance unit / shoe cabinet',
                ],
                'description' => [
                    'fr' => 'Un meuble d’entrÃ©e qui range les chaussures et les manteaux, Ã  la mesure exacte de votre entrÃ©e.',
                    'ar' => 'وحدة مدخل ترتب الأحذية والمعاطف، حسب مقاس مدخلك بالضبط.',
                    'en' => 'An entrance unit that stores shoes and coats, sized exactly to your hallway.',
                ],
                'note' => [
                    'fr' => 'Idéal pour une entrée propre et rangée.',
                    'ar' => 'مثالي لمدخل نظيف ومرتب.',
                    'en' => 'Ideal for a clean, tidy entrance.',
                ],
            ],
            [
                'code' => 'MDF-BUREAU',
                'category' => 'mdf',
                'slug' => 'bureau-sur-mesure',
                'price_from' => 1600,
                'unit' => 'piece',
                'name' => [
                    'fr' => 'Bureau / table de travail sur mesure',
                    'ar' => 'مكتب / طاولة عمل حسب الطلب',
                    'en' => 'Made-to-measure desk / work table',
                ],
                'description' => [
                    'fr' => 'Bureau en MDF à la bonne hauteur et à la bonne largeur, avec rangements, pour travailler ou étudier confortablement.',
                    'ar' => 'مكتب من MDF بالارتفاع والعرض المناسبين، مع تخزين، للعمل أو الدراسة براحة.',
                    'en' => 'MDF desk at the right height and width, with storage, for comfortable work or study.',
                ],
                'note' => null,
            ],
            [
                'code' => 'MDF-TABLE',
                'category' => 'mdf',
                'slug' => 'table-basse-sur-mesure',
                'price_from' => 800,
                'unit' => 'piece',
                'name' => [
                    'fr' => 'Table basse / tables gigognes',
                    'ar' => 'طاولة قهوة / طاولات متداخلة',
                    'en' => 'Coffee table / nesting tables',
                ],
                'description' => [
                    'fr' => 'Table basse en MDF, seule ou en tables gigognes, assortie à votre salon.',
                    'ar' => 'طاولة قهوة من MDF، منفردة أو متداخلة، متناسقة مع صالونك.',
                    'en' => 'MDF coffee table, single or nesting tables, matched to your living room.',
                ],
                'note' => null,
            ],
            [
                'code' => 'MDF-REPAR',
                'category' => 'mdf',
                'slug' => 'reparation-meuble-mdf',
                'price_from' => 300,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Réparation / modification de meuble existant',
                    'ar' => 'إصلاح / تعديل أثاث موجود',
                    'en' => 'Repair / modification of existing furniture',
                ],
                'description' => [
                    'fr' => 'Porte qui ferme mal, charnière cassée, finition abîmée : on répare ou on modifie votre meuble existant.',
                    'ar' => 'باب لا يغلق جيدا، مفصلة مكسورة، تشطيب تالف: نصلح أثاثك الموجود أو نعدله.',
                    'en' => 'Door that won’t close, broken hinge, damaged finish: we repair or modify your existing furniture.',
                ],
                'note' => [
                    'fr' => 'Portes, charnières ou finition.',
                    'ar' => 'أبواب، مفصلات أو تشطيب.',
                    'en' => 'Doors, hinges or finish.',
                ],
            ],
            [
                'code' => 'MDF-CNC',
                'category' => 'mdf',
                'slug' => 'decoupe-cnc',
                'image' => 'cnc.jpg',
                'price_from' => null,
                'unit' => 'm2',
                'name' => [
                    'fr' => 'Découpe CNC sur mesure',
                    'ar' => 'قص CNC حسب الطلب',
                    'en' => 'Custom CNC cutting',
                ],
                'description' => [
                    'fr' => 'Découpe CNC précise de vos panneaux MDF : formes, niches, motifs décoratifs, claustras et pièces sur mesure, à partir de votre plan ou de votre fichier.',
                    'ar' => 'قص CNC دقيق لألواح MDF: أشكال وتجاويف ونقوش زخرفية وفواصل وقطع حسب الطلب، انطلاقا من مخططك أو ملفك.',
                    'en' => 'Precise CNC cutting of your MDF panels: shapes, niches, decorative patterns, room dividers and custom pieces, from your plan or file.',
                ],
                'note' => [
                    'fr' => 'Prix selon le plan et la surface. Envoyez votre design avec la réservation.',
                    'ar' => 'الثمن حسب التصميم والمساحة. أرسل تصميمك مع الحجز.',
                    'en' => 'Price depends on the design and area. Send your design with the booking.',
                ],
            ],
            [
                'code' => 'PACK-ESSENTIEL',
                'category' => 'salon',
                'slug' => 'pack-salon-essentiel',
                'price_from' => 7900,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Pack Salon Essentiel',
                    'ar' => 'باقة الصالون الأساسية',
                    'en' => 'Essential Salon Pack',
                ],
                'description' => [
                    'fr' => 'Le salon essentiel, bien fini : meuble TV sur mesure, 6 spots LED, prises cachées pour la TV et les appareils.',
                    'ar' => 'الصالون الأساسي بتشطيب جيد: وحدة تلفاز حسب الطلب، 6 سبوتات LED، ومقابس مخفية للتلفاز والأجهزة.',
                    'en' => 'The essential living room, well finished: made-to-measure TV unit, 6 LED spotlights, hidden sockets for the TV and devices.',
                ],
                'note' => [
                    'fr' => 'Meuble TV sur mesure + 6 spots LED + prises cachées TV / appareils.',
                    'ar' => 'وحدة تلفاز حسب الطلب + 6 سبوتات LED + مقابس مخفية للتلفاز / الأجهزة.',
                    'en' => 'Made-to-measure TV unit + 6 LED spotlights + hidden TV / device sockets.',
                ],
            ],
            [
                'code' => 'PACK-CONFORT',
                'category' => 'salon',
                'slug' => 'pack-salon-confort',
                'price_from' => 14900,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Pack Salon Confort — le plus demandé',
                    'ar' => 'باقة الصالون المريحة — الأكثر طلباً',
                    'en' => 'Comfort Salon Pack — most requested',
                ],
                'description' => [
                    'fr' => 'Le salon complet qui plaît à tout le monde : meuble TV, habillage mural, LED cachée, spots, tableau organisé et table basse.',
                    'ar' => 'الصالون الكامل الذي يعجب الجميع: وحدة تلفاز، تكسية جدارية، LED مخفي، سبوتات، لوحة منظمة وطاولة قهوة.',
                    'en' => 'The complete living room everyone loves: TV unit, wall cladding, hidden LED, spotlights, organised panel and coffee table.',
                ],
                'note' => [
                    'fr' => 'Meuble TV + habillage mural + LED caché + spots + tableau organisé + table basse.',
                    'ar' => 'وحدة تلفاز + تكسية جدارية + LED مخفي + سبوتات + لوحة منظمة + طاولة قهوة.',
                    'en' => 'TV unit + wall cladding + hidden LED + spotlights + organised panel + coffee table.',
                ],
            ],
            [
                'code' => 'PACK-PREMIUM',
                'category' => 'salon',
                'slug' => 'pack-salon-premium',
                'price_from' => 24900,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Pack Salon Premium — complet',
                    'ar' => 'باقة الصالون الفاخرة — كاملة',
                    'en' => 'Premium Salon Pack — complete',
                ],
                'description' => [
                    'fr' => 'Le salon complet, sans compromis : MDF et électricité, éclairage complet, placard ou bibliothèque, finitions laquées.',
                    'ar' => 'الصالون الكامل بدون تنازلات: MDF وكهرباء، إضاءة كاملة، خزانة أو مكتبة، وتشطيبات لك.',
                    'en' => 'The complete living room, no compromises: MDF and electricity, full lighting, wardrobe or bookcase, lacquered finishes.',
                ],
                'note' => [
                    'fr' => 'Salon complet : MDF + électricité + éclairage complet + placard / bibliothèque + finitions laqué.',
                    'ar' => 'صالون كامل: MDF + كهرباء + إضاءة كاملة + خزانة / مكتبة + تشطيبات لك.',
                    'en' => 'Complete living room: MDF + electricity + full lighting + wardrobe / bookcase + lacquered finishes.',
                ],
            ],
            [
                'code' => 'CLIM-INSTALL',
                'category' => 'climatisation',
                'slug' => 'installation-climatiseur',
                'price_from' => 400,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Installation climatiseur (split)',
                    'ar' => 'تركيب مكيف هواء (سبليت)',
                    'en' => 'Air conditioner installation (split)',
                ],
                'description' => [
                    'fr' => 'Pose d\'un climatiseur split : unité intérieure et extérieure, tuyauterie, raccordement électrique et mise en service. On vous conseille aussi la puissance adaptée à la pièce.',
                    'ar' => 'تركيب مكيف سبليت: الوحدة الداخلية والخارجية، الأنابيب، التوصيل الكهربائي والتشغيل. ننصحك أيضا بالقدرة المناسبة للغرفة.',
                    'en' => 'Split air conditioner installation: indoor and outdoor units, piping, electrical connection and commissioning. We also advise on the right power for the room.',
                ],
                'note' => [
                    'fr' => 'Main-d\'œuvre + fixations. L\'appareil peut être fourni par nos soins ou par vous.',
                    'ar' => 'اليد العاملة + التثبيتات. يمكننا توفير الجهاز أو توفره أنت.',
                    'en' => 'Labour + fixings. The unit can be supplied by us or by you.',
                ],
            ],
            [
                'code' => 'CLIM-ENTRET',
                'category' => 'climatisation',
                'slug' => 'entretien-climatiseur',
                'price_from' => 200,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Entretien & nettoyage climatiseur',
                    'ar' => 'صيانة وتنظيف المكيف',
                    'en' => 'Air conditioner servicing & cleaning',
                ],
                'description' => [
                    'fr' => 'Nettoyage des filtres et de l\'unité intérieure, contrôle du gaz et des performances : un climatiseur propre consomme moins et refroidit mieux.',
                    'ar' => 'تنظيف الفلاتر والوحدة الداخلية، فحص الغاز والأداء: المكيف النظيف يستهلك أقل ويبرد أفضل.',
                    'en' => 'Filter and indoor unit cleaning, gas and performance check: a clean air conditioner uses less power and cools better.',
                ],
                'note' => [
                    'fr' => 'À faire une fois par an, avant l\'été.',
                    'ar' => 'يفضل مرة في السنة، قبل الصيف.',
                    'en' => 'Once a year, before summer.',
                ],
            ],
            [
                'code' => 'CLIM-DEPANN',
                'category' => 'climatisation',
                'slug' => 'depannage-climatiseur',
                'price_from' => 150,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Dépannage climatiseur',
                    'ar' => 'إصلاح المكيف',
                    'en' => 'Air conditioner repair',
                ],
                'description' => [
                    'fr' => 'Climatiseur qui ne refroidit plus, qui fuit ou qui fait du bruit : on diagnostique la panne et on répare — ou on vous dit franchement si le remplacement vaut mieux.',
                    'ar' => 'مكيف لا يبرد، يسرب الماء أو يصدر ضجيجا: نشخص العطل ونصلحه — أو نقول لك بصراحة إذا كان الاستبدال أفضل.',
                    'en' => 'Air conditioner not cooling, leaking or noisy: we diagnose the fault and repair it — or honestly tell you if replacement is better.',
                ],
                'note' => [
                    'fr' => 'Diagnostic déduit du prix si réparation le jour même.',
                    'ar' => 'ثمن التشخيص يخصم إذا تم الإصلاح في نفس اليوم.',
                    'en' => 'Diagnosis fee deducted if repaired the same day.',
                ],
            ],
            [
                'code' => 'DESIGN-MAISON',
                'category' => 'design',
                'slug' => 'conception-maison-complete',
                'price_from' => null,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Design maison complète — de zéro, avec tout l\'ameublement',
                    'ar' => 'تصميم المنزل كاملا — من الصفر، بكل الأثاث',
                    'en' => 'Complete home design — from scratch, with all furniture',
                ],
                'description' => [
                    'fr' => 'Notre service signature : on conçoit votre maison entière, de zéro, avec tout l\'ameublement — salon, chambres, cuisine, éclairage et décoration. Une seule équipe, un seul plan, un seul devis.',
                    'ar' => 'خدمتنا المميزة: نصمم منزلك كاملا، من الصفر، بكل الأثاث — الصالون، الغرف، المطبخ، الإضاءة والديكور. فريق واحد، مخطط واحد، عرض سعر واحد.',
                    'en' => 'Our signature service: we design your entire home, from scratch, with all the furniture — living room, bedrooms, kitchen, lighting and decoration. One team, one plan, one quote.',
                ],
                'note' => [
                    'fr' => 'Prix sur devis uniquement — chaque maison est différente. Visite + plan 3D + liste d\'ameublement.',
                    'ar' => 'السعر حسب عرض الأسعار فقط — كل منزل مختلف. زيارة + مخطط ثلاثي الأبعاد + قائمة الأثاث.',
                    'en' => 'Quote only — every home is different. Visit + 3D plan + furniture list.',
                ],
            ],
            [
                'code' => 'IND-INSTALL',
                'category' => 'industrie',
                'slug' => 'installation-electrique-industrielle',
                'price_from' => null,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Installation électrique industrielle',
                    'ar' => 'تركيب كهرباء صناعية',
                    'en' => 'Industrial electrical installation',
                ],
                'description' => [
                    'fr' => 'Installation électrique pour ateliers, usines et locaux professionnels : câblage, armoires, prises de force et mise en service, selon les normes.',
                    'ar' => 'تركيب كهربائي للورشات والمصانع والمحلات المهنية: أسلاك، خزائن، مقابس قوية والتشغيل، حسب المعايير.',
                    'en' => 'Electrical installation for workshops, factories and business premises: cabling, cabinets, power sockets and commissioning, to standard.',
                ],
                'note' => [
                    'fr' => 'Sur devis après visite technique.',
                    'ar' => 'حسب عرض الأسعار بعد زيارة تقنية.',
                    'en' => 'Quote after a technical visit.',
                ],
            ],
            [
                'code' => 'IND-TABLEAU',
                'category' => 'industrie',
                'slug' => 'tableau-industriel-mise-aux-normes',
                'price_from' => null,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Tableau industriel & mise aux normes',
                    'ar' => 'لوحة صناعية والمطابقة للمعايير',
                    'en' => 'Industrial panel & compliance',
                ],
                'description' => [
                    'fr' => 'Tableau général industriel, disjoncteurs de puissance, mise à la terre et mise aux normes de votre installation existante.',
                    'ar' => 'لوحة رئيسية صناعية، قواطع قوية، تأريض ومطابقة تركيبك الحالي للمعايير.',
                    'en' => 'Industrial main panel, power breakers, earthing and bringing your existing installation up to standard.',
                ],
                'note' => [
                    'fr' => 'Sur devis après visite technique.',
                    'ar' => 'حسب عرض الأسعار بعد زيارة تقنية.',
                    'en' => 'Quote after a technical visit.',
                ],
            ],
            [
                'code' => 'IND-CABLAGE',
                'category' => 'industrie',
                'slug' => 'cablage-atelier-usine',
                'price_from' => null,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Câblage atelier / usine',
                    'ar' => 'تمديد أسلاك الورشة / المصنع',
                    'en' => 'Workshop / factory cabling',
                ],
                'description' => [
                    'fr' => 'Câblage neuf ou refonte du câblage d\'un atelier ou d\'une usine : chemins de câbles, prises triphasées, éclairage industriel.',
                    'ar' => 'تمديد أسلاك جديدة أو إعادة تمديد ورشة أو مصنع: مسارات أسلاك، مقابس ثلاثية الطور، إضاءة صناعية.',
                    'en' => 'New cabling or rewiring for a workshop or factory: cable trays, three-phase sockets, industrial lighting.',
                ],
                'note' => [
                    'fr' => 'Sur devis après visite technique.',
                    'ar' => 'حسب عرض الأسعار بعد زيارة تقنية.',
                    'en' => 'Quote after a technical visit.',
                ],
            ],
            [
                'code' => 'MAINT-CONTRAT',
                'category' => 'maintenance',
                'slug' => 'contrat-maintenance',
                'price_from' => null,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Contrat de maintenance',
                    'ar' => 'عقد صيانة',
                    'en' => 'Maintenance contract',
                ],
                'description' => [
                    'fr' => 'Un contrat de maintenance pour votre maison, commerce ou atelier : visites régulières, contrôle électrique, priorité en cas de panne.',
                    'ar' => 'عقد صيانة لمنزلك أو محلك أو ورشتك: زيارات منتظمة، فحص كهربائي، وأولوية عند العطل.',
                    'en' => 'A maintenance contract for your home, shop or workshop: regular visits, electrical checks, priority when something breaks.',
                ],
                'note' => [
                    'fr' => 'Prix selon la taille du lieu et la fréquence des visites — sur devis.',
                    'ar' => 'السعر حسب حجم المكان وتكرار الزيارات — حسب عرض الأسعار.',
                    'en' => 'Price depends on the size of the premises and visit frequency — on quote.',
                ],
            ],
            [
                'code' => 'MAINT-PREVENT',
                'category' => 'maintenance',
                'slug' => 'maintenance-preventive',
                'price_from' => 300,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Maintenance préventive (visite de contrôle)',
                    'ar' => 'صيانة وقائية (زيارة فحص)',
                    'en' => 'Preventive maintenance (inspection visit)',
                ],
                'description' => [
                    'fr' => 'Visite de contrôle complète : tableau, prises, éclairage, climatisation — on repère les faiblesses avant qu\'elles deviennent des pannes.',
                    'ar' => 'زيارة فحص كاملة: اللوحة، المقابس، الإضاءة، المكيف — نكتشف نقاط الضعف قبل أن تتحول إلى أعطال.',
                    'en' => 'Full inspection visit: panel, sockets, lighting, air conditioning — we spot weaknesses before they become breakdowns.',
                ],
                'note' => [
                    'fr' => 'Rapport écrit remis après la visite.',
                    'ar' => 'تقرير مكتوب يسلم بعد الزيارة.',
                    'en' => 'Written report provided after the visit.',
                ],
            ],
            [
                'code' => 'MAINT-URGENT',
                'category' => 'maintenance',
                'slug' => 'depannage-urgent',
                'price_from' => 200,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Dépannage urgent',
                    'ar' => 'إصلاح عاجل',
                    'en' => 'Emergency repair',
                ],
                'description' => [
                    'fr' => 'Panne urgente — coupure, disjoncteur qui saute, odeur de brûlé : on intervient vite pour sécuriser et remettre en marche.',
                    'ar' => 'عطل عاجل — انقطاع، قاطع يفصل، رائحة احتراق: نتدخل بسرعة للتأمين وإعادة التشغيل.',
                    'en' => 'Urgent breakdown — outage, tripping breaker, burning smell: we come fast to make it safe and get things running again.',
                ],
                'note' => [
                    'fr' => 'Casablanca : intervention le jour même quand c\'est possible.',
                    'ar' => 'الدار البيضاء: التدخل في نفس اليوم عندما يكون ممكنا.',
                    'en' => 'Casablanca: same-day visit when possible.',
                ],
            ],
            [
                'code' => 'PISC-CONSTR',
                'category' => 'piscines',
                'slug' => 'construction-piscine',
                'price_from' => null,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Construction / installation piscine',
                    'ar' => 'بناء / تركيب مسبح',
                    'en' => 'Swimming pool construction / installation',
                ],
                'description' => [
                    'fr' => 'Votre piscine, du terrassement à la mise en eau : structure, étanchéité, filtration, éclairage et margelles — avec un seul interlocuteur.',
                    'ar' => 'مسبحك، من الحفر إلى ملء الماء: البنية، العزل، الفلترة، الإضاءة والحواف — مع مخاطب واحد.',
                    'en' => 'Your pool, from excavation to filling: structure, waterproofing, filtration, lighting and edging — with a single point of contact.',
                ],
                'note' => [
                    'fr' => 'Grand projet : étude et devis détaillé après visite du terrain.',
                    'ar' => 'مشروع كبير: دراسة وعرض سعر مفصل بعد زيارة الموقع.',
                    'en' => 'Big project: study and detailed quote after a site visit.',
                ],
            ],
            [
                'code' => 'PISC-NETTOY',
                'category' => 'piscines',
                'slug' => 'nettoyage-piscine',
                'price_from' => 300,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Nettoyage piscine',
                    'ar' => 'تنظيف المسبح',
                    'en' => 'Pool cleaning',
                ],
                'description' => [
                    'fr' => 'Nettoyage complet de votre piscine : fond, parois, ligne d\'eau et skimmers — eau claire et saine, sans que vous touchiez à rien.',
                    'ar' => 'تنظيف كامل لمسبحك: القاع، الجدران، خط الماء والمصافي — ماء صاف وصحي، دون أن تلمس شيئا.',
                    'en' => 'Complete pool cleaning: floor, walls, waterline and skimmers — clear healthy water, without you lifting a finger.',
                ],
                'note' => [
                    'fr' => 'Par passage, ou en abonnement régulier.',
                    'ar' => 'لكل زيارة، أو باشتراك منتظم.',
                    'en' => 'Per visit, or on a regular subscription.',
                ],
            ],
            [
                'code' => 'PISC-POMPE',
                'category' => 'piscines',
                'slug' => 'entretien-pompe-filtration',
                'price_from' => 200,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Entretien pompe & filtration',
                    'ar' => 'صيانة المضخة والفلترة',
                    'en' => 'Pump & filtration servicing',
                ],
                'description' => [
                    'fr' => 'Entretien de la pompe, du filtre et du système de filtration : votre piscine reste propre et l\'équipement dure plus longtemps.',
                    'ar' => 'صيانة المضخة والفلتر ونظام الفلترة: مسبحك يبقى نظيفا والمعدات تدوم أطول.',
                    'en' => 'Pump, filter and filtration system servicing: your pool stays clean and the equipment lasts longer.',
                ],
                'note' => [
                    'fr' => 'À faire au moins une fois par an.',
                    'ar' => 'مرة في السنة على الأقل.',
                    'en' => 'At least once a year.',
                ],
            ],
            [
                'code' => 'PUITS-REPAR',
                'category' => 'puits',
                'slug' => 'reparation-puits',
                'price_from' => 500,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Réparation de puits',
                    'ar' => 'إصلاح البئر',
                    'en' => 'Well repair',
                ],
                'description' => [
                    'fr' => 'Puits bouché, maçonnerie abîmée, eau qui baisse : on diagnostique et on répare votre puits pour retrouver une eau claire.',
                    'ar' => 'بئر مسدود، بناء متضرر، ماء ينقص: نشخص ونصلح بئرك لتعود المياه صافية.',
                    'en' => 'Blocked well, damaged masonry, falling water: we diagnose and repair your well to bring back clear water.',
                ],
                'note' => [
                    'fr' => 'Selon la profondeur et l\'état du puits — devis après visite.',
                    'ar' => 'حسب عمق البئر وحالته — عرض السعر بعد الزيارة.',
                    'en' => 'Depending on the well\'s depth and condition — quote after a visit.',
                ],
            ],
            [
                'code' => 'PUITS-POMPE',
                'category' => 'puits',
                'slug' => 'installation-pompe-puits',
                'price_from' => 800,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Installation pompe de puits',
                    'ar' => 'تركيب مضخة البئر',
                    'en' => 'Well pump installation',
                ],
                'description' => [
                    'fr' => 'Pose d\'une pompe de puits adaptée à votre profondeur et à votre besoin : eau pour la maison, le jardin ou l\'irrigation.',
                    'ar' => 'تركيب مضخة بئر مناسبة لعمقك وحاجتك: ماء للمنزل أو الحديقة أو السقي.',
                    'en' => 'Well pump installation matched to your depth and needs: water for the house, garden or irrigation.',
                ],
                'note' => [
                    'fr' => 'Pompe fournie par nos soins ou par vous.',
                    'ar' => 'المضخة من عندنا أو من عندك.',
                    'en' => 'Pump supplied by us or by you.',
                ],
            ],
            [
                'code' => 'ELEC-DOMOT',
                'category' => 'electricite',
                'slug' => 'domotique-maison-intelligente',
                'price_from' => 1000,
                'unit' => 'forfait',
                'name' => [
                    'fr' => 'Domotique (maison intelligente)',
                    'ar' => 'المنزل الذكي (دوموتيك)',
                    'en' => 'Smart home (home automation)',
                ],
                'description' => [
                    'fr' => 'Votre maison qui obéit au doigt et à l\'œil : éclairage, volets et climatisation pilotés depuis votre téléphone, avec des scénarios simples.',
                    'ar' => 'منزلك يطيعك: إضاءة وستائر ومكيف تتحكم فيها من هاتفك، مع سيناريوهات بسيطة.',
                    'en' => 'Your home at your fingertips: lighting, shutters and air conditioning controlled from your phone, with simple scenes.',
                ],
                'note' => [
                    'fr' => 'Compatible avec la plupart des installations existantes.',
                    'ar' => 'متوافق مع معظم التركيبات الموجودة.',
                    'en' => 'Compatible with most existing installations.',
                ],
            ],
        ];
    }
}
