<?php

namespace Database\Seeders;

use App\Models\FooterBlock;
use App\Models\FooterBlockType;
use Illuminate\Database\Seeder;

class FooterBlocksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locales = config('languages');

        // Get FooterBlockType IDs
        $casinoReviewCriteria = FooterBlockType::whereHas('translations', function ($query) {
            $query->where('title', 'Casino review criteria');
        })->first();

        $expertRatingCalculation = FooterBlockType::whereHas('translations', function ($query) {
            $query->where('title', 'Expert rating calculation');
        })->first();

        $bestCasinosFeatures = FooterBlockType::whereHas('translations', function ($query) {
            $query->where('title', 'The best casinos features');
        })->first();

        $trustReviewsReasons = FooterBlockType::whereHas('translations', function ($query) {
            $query->where('title', 'Trust reviews reasons');
        })->first();

        $casinoChoiceCriteria = FooterBlockType::whereHas('translations', function ($query) {
            $query->where('title', 'Casino choice criteria');
        })->first();

        // Block type - Casino review criteria (ID: 1)
        $sortOrder = 10;

        // Block description
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoReviewCriteria->id,
            'is_block_description' => true,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Наши критерии обзора онлайн-казино';
                    $text = 'Вот предварительный просмотр основных вещей, которые мы ищем при исследовании обзора онлайн-казино. Чтобы иметь лучшее представление об этих казино, мы не только регистрируемся и пополняем счет в онлайн-казино, но также читаем форумы и отзывы пользователей вместе с другими экспертными обзорами. Это помогает нам получить полную картину сайтов, чтобы мы могли предложить нашим игрокам самую точную информацию.';
                    break;
                case 'en':
                    $title = 'Our online casino review criteria';
                    $text = 'Here\'s a preview of the main things we look for when researching an online casino review. To have the best insight into these casinos, we not only sign up and deposit at the online casinos, but we also read forums and user reviews alongside other expert reviews. This helps us get a full picture of the sites, so we can offer our players the most accurate information.';
                    break;
                case 'tr':
                    $title = 'Çevrimiçi kumarhane inceleme kriterlerimiz';
                    $text = 'Bir çevrimiçi kumarhane incelemesini araştırırken aradığımız ana şeylerin önizlemesi işte burada. Bu kumarhaneler hakkında en iyi içgörüye sahip olmak için sadece çevrimiçi kumarhanelere kaydolmak ve para yatırmakla kalmıyoruz, aynı zamanda forumları ve kullanıcı yorumlarını diğer uzman incelemeleriyle birlikte okuyoruz. Bu, sitelerin tam bir resmini elde etmemize yardımcı olur, böylece oyuncularımıza en doğru bilgileri sunabiliriz.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Security & licenses
        $sortOrder += 10;
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoReviewCriteria->id,
            'is_block_description' => false,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Безопасность и лицензии';
                    $text = 'Мы рекомендуем только казино с действительными лицензиями от надежных регуляторов. Все сайты проходят проверки безопасности, чтобы гарантировать честную игру с использованием сертифицированных ГСЧ.';
                    break;
                case 'en':
                    $title = 'Security & licenses';
                    $text = 'We only recommend casinos with valid licenses from trusted regulators. All sites undergo safety checks to ensure fair gameplay using certified RNGs.';
                    break;
                case 'tr':
                    $title = 'Güvenlik ve lisanslar';
                    $text = 'Sadece güvenilir düzenleyicilerden geçerli lisansları olan kumarhaneleri öneriyoruz. Tüm siteler, sertifikalı RNG\'ler kullanarak adil oyun sağlamak için güvenlik kontrollerinden geçer.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Bonuses & Promotions
        $sortOrder += 10;
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoReviewCriteria->id,
            'is_block_description' => false,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Бонусы и промоакции';
                    $text = 'Мы проверяем условия бонусов, чтобы убедиться, что они справедливы - низкие требования по отыгрышу, достаточно времени и реальная ценность. Постоянные промоакции и программы VIP - это большой плюс.';
                    break;
                case 'en':
                    $title = 'Bonuses & Promotions';
                    $text = 'We verify bonus terms to ensure they\'re fair — low wagering, enough time, and real value. Ongoing promos and VIP programs are a big plus.';
                    break;
                case 'tr':
                    $title = 'Bonuslar ve promosyonlar';
                    $text = 'Bonus şartlarını adil olduklarından emin olmak için doğruluyoruz - düşük bahis, yeterli zaman ve gerçek değer. Devam eden promosyonlar ve VIP programları büyük bir artıdır.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Games & Software
        $sortOrder += 10;
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoReviewCriteria->id,
            'is_block_description' => false,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Игры и программное обеспечение';
                    $text = 'Мы тестируем все игры казино на реальные деньги. Лучшее казино предлагает широкий выбор названий, джекпотов и качественного программного обеспечения - с возможностью и игры, и загрузки.';
                    break;
                case 'en':
                    $title = 'Games & Software';
                    $text = 'We test every casino\'s games with real money. A top casino offers a wide variety of titles, jackpots, and quality software — with both play and download options.';
                    break;
                case 'tr':
                    $title = 'Oyunlar ve yazılım';
                    $text = 'Her kumarhanenin oyunlarını gerçek parayla test ediyoruz. En iyi kumarhane, hem oyun hem de indirme seçenekleriyle birlikte çeşitli başlıklar, jackpotlar ve kaliteli yazılım sunar.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Banking & Payments
        $sortOrder += 10;
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoReviewCriteria->id,
            'is_block_description' => false,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Банковские операции и платежи';
                    $text = 'Быстрые и безопасные депозиты и вывод средств - это must-have. Мы предпочитаем казино с электронными кошельками, поддержкой криптовалюты и RTP выше 94%.';
                    break;
                case 'en':
                    $title = 'Banking & Payments';
                    $text = 'Fast, secure deposits and withdrawals are a must. We prefer casinos with eWallets, crypto support, and RTPs above 94%.';
                    break;
                case 'tr':
                    $title = 'Bankacılık ve ödemeler';
                    $text = 'Hızlı, güvenli para yatırma ve çekme işlemleri şarttır. eWallet\'lara, kripto desteğine ve %94\'ün üzerinde RTP\'lere sahip kumarhaneleri tercih ediyoruz.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Customer Support
        $sortOrder += 10;
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoReviewCriteria->id,
            'is_block_description' => false,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Служба поддержки';
                    $text = 'Надежная круглосуточная поддержка должна включать чат в реальном времени, электронную почту и телефон. Также ожидаются полезные часто задаваемые вопросы и политики безопасности игроков.';
                    break;
                case 'en':
                    $title = 'Customer Support';
                    $text = 'Reliable 24/7 support should include live chat, email, and phone. Helpful FAQs and player safety policies are also expected.';
                    break;
                case 'tr':
                    $title = 'Müşteri desteği';
                    $text = 'Güvenilir 7/24 destek, canlı sohbet, e-posta ve telefon içermelidir. Yardımcı SSS ve oyuncu güvenliği politikaları da beklenir.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Mobile
        $sortOrder += 10;
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoReviewCriteria->id,
            'is_block_description' => false,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Мобильные устройства';
                    $text = 'Отличное мобильное казино должно плавно работать на всех устройствах, будь то приложение или браузер - с полным доступом к играм и интуитивным интерфейсом.';
                    break;
                case 'en':
                    $title = 'Mobile';
                    $text = 'A great mobile casino should run smoothly on all devices, whether via app or browser — with full game access and an intuitive interface.';
                    break;
                case 'tr':
                    $title = 'Mobil';
                    $text = 'Harika bir mobil kumarhane, uygulama veya tarayıcı yoluyla tüm cihazlarda sorunsuz çalışmalıdır - tam oyun erişimi ve sezgisel bir arayüz ile.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Localization
        $sortOrder += 10;
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoReviewCriteria->id,
            'is_block_description' => false,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Локализация';
                    $text = 'Казино должны поддерживать несколько языков и валют, а также иметь лицензии для регионов, которые они обслуживают - обеспечивая локализованный и законный опыт.';
                    break;
                case 'en':
                    $title = 'Localization';
                    $text = 'Casinos must support multiple languages and currencies, plus hold licenses for the regions they serve — ensuring a localized, legal experience.';
                    break;
                case 'tr':
                    $title = 'Yerelleştirme';
                    $text = 'Kumarhaneler, birden fazla dili ve para birimini desteklemeli ve hizmet verdikleri bölgeler için lisanslara sahip olmalıdırlar - böylece yerelleştirilmiş, yasal bir deneyim sağlanır.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Block type - Expert rating calculation (ID: 2)
        $sortOrder = 10;

        // Block description
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $expertRatingCalculation->id,
            'is_block_description' => true,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Как рассчитываются наши экспертные рейтинги';
                    $text = 'Теперь вы знаете функции, которые наши эксперты ожидают найти в лучшем казино, и процесс, через который они проходят для тщательного тестирования каждого. Хотя все это ключевое значение для определения того, какие казино мы рекомендуем вам, мы понимаем, что игроки ценят некоторые из них немного больше, чем другие. Ниже приведен разбивка того, как каждая из семи категорий обзора влияет на общий экспертный рейтинг казино на нашем сайте.';
                    break;
                case 'en':
                    $title = 'How our expert ratings are calculated';
                    $text = 'So now you know the features our experts expect to find at a top casino and the process they go through to thoroughly test each one. Although these are all key in determining which casinos we\'ll recommend to you, we realize that players value some a little more than others. Below is a breakdown of how each of the seven review categories contributes to a casino\'s overall expert rating on our site.';
                    break;
                case 'tr':
                    $title = 'Uzman puanlarımız nasıl hesaplanır';
                    $text = 'Artık uzmanlarımızın birinci sınıf bir kumarhanede bulmayı beklediği özellikleri ve her birini kapsamlı bir şekilde test etmek için geçtikleri süreci biliyorsunuz. Bunların hepsi size hangi kumarhaneleri önereceğimizi belirlemede kilit olsa da, oyuncuların bazılarını diğerlerinden biraz daha değerli bildiğini fark ediyoruz. Aşağıda, yedi inceleme kategorisinin kumarhanenin sitedeki genel uzman puanına nasıl katkıda bulunduğunun dökümü yer almaktadır.';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Block type - The best casinos features (ID: 3)
        $sortOrder = 10;

        // Block description
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $bestCasinosFeatures->id,
            'is_block_description' => true,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Особенности лучших онлайн-казино 2025';
                    break;
                case 'en':
                    $title = 'Features of the best online casinos 2025';
                    break;
                case 'tr':
                    $title = 'En iyi çevrimiçi kumarhanelerin özellikleri 2025';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Individual features
        $features = [
            'Best reviewed casino overall' => [
                'ru' => 'Лучшее казино по отзывам в целом',
                'en' => 'Best reviewed casino overall',
                'tr' => 'Genel olarak en çok incelenen kumarhane',
            ],
            'Best for casino bonuses' => [
                'ru' => 'Лучшее для бонусов казино',
                'en' => 'Best for casino bonuses',
                'tr' => 'Kumarhane bonusları için en iyisi',
            ],
            'Best for fast withdrawals' => [
                'ru' => 'Лучшее для быстрых выводов',
                'en' => 'Best for fast withdrawals',
                'tr' => 'Hızlı para çekme işlemleri için en iyisi',
            ],
            'Best for high payouts' => [
                'ru' => 'Лучшее для высоких выплат',
                'en' => 'Best for high payouts',
                'tr' => 'Yüksek ödemeler için en iyisi',
            ],
            'Popular casino games' => [
                'ru' => 'Популярные игры казино',
                'en' => 'Popular casino games',
                'tr' => 'Popüler kumarhane oyunları',
            ],
            'Top payment methods' => [
                'ru' => 'Лучшие способы оплаты',
                'en' => 'Top payment methods',
                'tr' => 'En iyi ödeme yöntemleri',
            ],
            'Compatible devices' => [
                'ru' => 'Совместимые устройства',
                'en' => 'Compatible devices',
                'tr' => 'Uyumlu cihazlar',
            ],
        ];

        foreach ($features as $enTitle => $translations) {
            $sortOrder += 10;
            $footerBlock = FooterBlock::create([
                'footer_block_type_id' => $bestCasinosFeatures->id,
                'is_block_description' => false,
                'sort_order' => $sortOrder,
                'active' => true,
            ]);

            foreach ($locales as $key => $locale) {
                $footerBlock->translations()->create([
                    'locale' => $locale,
                    'title' => $translations[$locale],
                    'text' => null,
                ]);
            }
        }

        // Block type - Trust reviews reasons (ID: 4)
        $sortOrder = 10;

        // Block description
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $trustReviewsReasons->id,
            'is_block_description' => true,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Почему доверять обзорам CASINO?';
                    $text = '';
                    break;
                case 'en':
                    $title = 'Why trust CASINO reviews?';
                    $text = '';
                    break;
                case 'tr':
                    $title = 'Neden CASINO incelemelerine güvenilmeli?';
                    $text = '';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Trust reasons
        $trustReasons = [
            [
                'titles' => [
                    'ru' => '500+',
                    'en' => '500+',
                    'tr' => '500+',
                ],
                'texts' => [
                    'ru' => 'онлайн-казино независимо протестировано и оценено нашими экспертами',
                    'en' => 'online casinos independently tested and reviewed by our experts',
                    'tr' => 'çevrimiçi kumarhaneler uzmanlarımız tarafından bağımsız olarak test edildi ve incelendi',
                ],
            ],
            [
                'titles' => [
                    'ru' => 'Более $35 млн',
                    'en' => 'Over $35 m',
                    'tr' => '35 milyon doların üzerinde',
                ],
                'texts' => [
                    'ru' => 'в выигрышах было заявлено игроками через наши рекомендации',
                    'en' => 'in winnings have been claimed by players through our recommendations',
                    'tr' => 'kazançlar oyuncular tarafından önerilerimiz aracılığıyla talep edildi',
                ],
            ],
            [
                'titles' => [
                    'ru' => '300+',
                    'en' => '300+',
                    'tr' => '300+',
                ],
                'texts' => [
                    'ru' => 'бонусов ежемесячно проверяется и тестируется нашей командой',
                    'en' => 'bonuses are reviewed and tested monthly by our team',
                    'tr' => 'bonuslar ekibimiz tarafından aylık olarak incelenir ve test edilir',
                ],
            ],
            [
                'titles' => [
                    'ru' => 'Более 17 000+',
                    'en' => 'Our 17,000+',
                    'tr' => '17.000+',
                ],
                'texts' => [
                    'ru' => 'бесплатных игр было сыграно более миллиона раз',
                    'en' => 'free games have been played over a million times',
                    'tr' => 'ücretsiz oyunlar bir milyonun üzerinde kez oynandı',
                ],
            ],
        ];

        foreach ($trustReasons as $reason) {
            $sortOrder += 10;
            $footerBlock = FooterBlock::create([
                'footer_block_type_id' => $trustReviewsReasons->id,
                'is_block_description' => false,
                'sort_order' => $sortOrder,
                'active' => true,
            ]);

            foreach ($locales as $key => $locale) {
                $footerBlock->translations()->create([
                    'locale' => $locale,
                    'title' => $reason['titles'][$locale],
                    'text' => $reason['texts'][$locale],
                ]);
            }
        }

        // Block type - Casino choice criteria (ID: 5)
        $sortOrder = 10;

        // Block description
        $footerBlock = FooterBlock::create([
            'footer_block_type_id' => $casinoChoiceCriteria->id,
            'is_block_description' => true,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        foreach ($locales as $key => $locale) {
            $title = '';
            $text = '';

            switch ($locale) {
                case 'ru':
                    $title = 'Как выбрать правильное казино? CASINO делится нашими 5 главными советами';
                    $text = '';
                    break;
                case 'en':
                    $title = 'How do I choose the right casino? CASINO share our top 5 tips';
                    $text = '';
                    break;
                case 'tr':
                    $title = 'Doğru kumarhaneyi nasıl seçerim? CASINO en iyi 5 ipucumuzu paylaşıyor';
                    $text = '';
                    break;
            }

            $footerBlock->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'text' => $text,
            ]);
        }

        // Choice criteria
        $criteria = [
            [
                'titles' => [
                    'ru' => 'Проведите исследование',
                    'en' => 'Do your research',
                    'tr' => 'Araştırmanızı yapın',
                ],
                'texts' => [
                    'ru' => 'Всегда полезно прочитать несколько обзоров онлайн-казино перед выбором, чтобы сравнить, что разные казино могут предложить. Вы также можете проверить наш список сайтов, которых следует избегать, чтобы узнать о особенно опасных или ненадежных казино.',
                    'en' => 'It\'s always a good idea to read a few online casino reviews before making your choice, to compare what different casinos have to offer. You can also check our list of sites to avoid, to find out about particularly dangerous or untrustworthy casinos.',
                    'tr' => 'Farklı kumarhanelerin neler sunduğunu karşılaştırmak için seçim yapmadan önce birkaç çevrimiçi kumarhane incelemesi okumak her zaman iyi bir fikirdir. Özellikle tehlikeli veya güvenilmez kumarhaneler hakkında bilgi edinmek için kaçınılması gereken siteler listemizi de kontrol edebilirsiniz.',
                ],
            ],
            [
                'titles' => [
                    'ru' => 'Убедитесь, что это доступно в вашей стране',
                    'en' => 'Make sure it\'s available in your country',
                    'tr' => 'Ülkenizde mevcut olduğundan emin olun',
                ],
                'texts' => [
                    'ru' => 'Не все онлайн-казино принимают игроков отовсюду в мире. Даже если это так, они могут не предлагать поддержку, которая особенно подходит для каждой страны. Свяжитесь со службой поддержки клиентов перед регистрацией, если вы не уверены.',
                    'en' => 'Not all online casinos accept players from everywhere in the world. Even if they do, they may not offer support that\'s particularly suitable for every country. Get in touch with customer service before joining if you\'re unsure.',
                    'tr' => 'Tüm çevrimiçi kumarhaneler dünyadaki her yerden oyuncuları kabul etmez. Bilseler bile her ülke için özellikle uygun destek sunmayabilirler. Emin olamıyorsanız katılmadan önce müşteri hizmetleriyle iletişime geçin.',
                ],
            ],
            [
                'titles' => [
                    'ru' => 'Протестируйте бесплатные игры',
                    'en' => 'Test the free games',
                    'tr' => 'Ücretsiz oyunları test edin',
                ],
                'texts' => [
                    'ru' => 'Многие казино предлагают бесплатные игры, которые вы можете попробовать без создания учетной записи. Это отличный способ понять некоторые из их игр и посмотреть, нравятся ли они вам, прежде чем вносить реальные деньги.',
                    'en' => 'Many casinos offer free games that you can try without having to create an account. This is a great way to get a feel for some of their games and see if you like them before depositing any real money.',
                    'tr' => 'Birçok kumarhane, hesap oluşturmak zorunda kalmadan deneyebileceğiniz ücretsiz oyunlar sunar. Bu, gerçek para yatırmadan önce oyunlarının bazılarını denemek ve beğenip beğenmediğinizi görmek için harika bir yoldur.',
                ],
            ],
            [
                'titles' => [
                    'ru' => 'Поймите требования бонуса',
                    'en' => 'Understand bonus requirements',
                    'tr' => 'Bonus gereksinimlerini anlayın',
                ],
                'texts' => [
                    'ru' => 'Чаще всего, чем больше бонус, тем лучше он. Хотя это может быть правдой, вам также нужно изучить требования по отыгрышу бонуса. Важно знать, сколько вам нужно сыграть, чтобы получить право на получение выигрышей.',
                    'en' => 'More often than not, the bigger the bonus, the better it is. While this may be true, you need to examine the bonus wagering requirements too. It\'s important to know how much you need to play through in order to claim your winnings.',
                    'tr' => 'Çoğunlukla bonus ne kadar büyükse o kadar iyidir. Bu doğru olsa da bonus bahis gereksinimlerini de incelemelisiniz. Kazançlarınızı talep etmek için ne kadar oynamanız gerektiğini bilmek önemlidir.',
                ],
            ],
            [
                'titles' => [
                    'ru' => 'Проверьте скорость выплаты',
                    'en' => 'Check the payout speed',
                    'tr' => 'Ödeme hızını kontrol edin',
                ],
                'texts' => [
                    'ru' => 'Нет ничего хуже, чем выиграть огромный джекпот, а затем сидеть и ждать неделями или даже месяцами, прежде чем вы сможете получить его. Вам нужно онлайн-казино с быстрым временем выплаты.',
                    'en' => 'There\'s nothing worse than winning a huge jackpot and then sitting and waiting for weeks or even months before you can claim it. You\'ll want an online casino with a fast payout time.',
                    'tr' => 'Devasa bir jackpottan kazandıktan sonra onu talep edebilmek için haftalarca veya aylarca oturup beklemekten daha kötüsü yoktur. Hızlı ödeme süresine sahip bir çevrimiçi kumarhane isteyeceksiniz.',
                ],
            ],
        ];

        foreach ($criteria as $criterion) {
            $sortOrder += 10;
            $footerBlock = FooterBlock::create([
                'footer_block_type_id' => $casinoChoiceCriteria->id,
                'is_block_description' => false,
                'sort_order' => $sortOrder,
                'active' => true,
            ]);

            foreach ($locales as $key => $locale) {
                $footerBlock->translations()->create([
                    'locale' => $locale,
                    'title' => $criterion['titles'][$locale],
                    'text' => $criterion['texts'][$locale],
                ]);
            }
        }
    }
}
