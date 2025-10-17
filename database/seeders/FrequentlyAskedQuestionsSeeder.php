<?php

namespace Database\Seeders;

use App\Models\FrequentlyAskedQuestion;
use Illuminate\Database\Seeder;

class FrequentlyAskedQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'sort_order' => 1,
                'active' => true,
                'translations' => [
                    [
                        'locale' => 'en',
                        'question' => 'How can I submit a casino to be listed?',
                        'answer' => 'You can suggest a casino by contacting our team via the contact form or email. Each submission undergoes manual review to ensure it meets our quality, security, and transparency standards before being published.',
                    ],
                    [
                        'locale' => 'ru',
                        'question' => 'Как я могу предложить казино для размещения в списке?',
                        'answer' => 'Вы можете предложить казино, связавшись с нашей командой через контактную форму или электронную почту. Каждое предложение проходит ручную проверку, чтобы убедиться, что оно соответствует нашим стандартам качества, безопасности и прозрачности перед публикацией.',
                    ],
                    [
                        'locale' => 'tr',
                        'question' => 'Bir kumarhaneyi listelemek için nasıl başvurabilirim?',
                        'answer' => 'İletişim formu veya e-posta yoluyla ekibimizle iletişime geçerek bir kumarhane önerebilirsiniz. Her gönderim, yayınlanmadan önce kalite, güvenlik ve şeffaflık standartlarımıza uygunluğunu sağlamak için manuel incelemeden geçer.',
                    ],
                ],
            ],
            [
                'sort_order' => 2,
                'active' => true,
                'translations' => [
                    [
                        'locale' => 'en',
                        'question' => 'How is the casino rating calculated?',
                        'answer' => 'Our casino ratings are based on a combination of expert reviews and real user feedback. We consider factors such as license validity, payout speed, game variety, bonus fairness, mobile usability, and customer support. Each casino is manually reviewed and updated regularly to ensure transparency and reliability.',
                    ],
                    [
                        'locale' => 'ru',
                        'question' => 'Как рассчитывается рейтинг казино?',
                        'answer' => 'Наши рейтинги казино основаны на сочетании экспертных обзоров и реальных отзывов пользователей. Мы учитываем такие факторы, как действительность лицензии, скорость выплат, разнообразие игр, честность бонусов, удобство мобильных устройств и служба поддержки. Каждое казино вручную проверяется и регулярно обновляется для обеспечения прозрачности и надежности.',
                    ],
                    [
                        'locale' => 'tr',
                        'question' => 'Kumarhane puanlaması nasıl hesaplanır?',
                        'answer' => 'Kumarhane puanlarımız, uzman incelemeleri ve gerçek kullanıcı geri bildirimlerinin bir kombinasyonuna dayanmaktadır. Lisans geçerliliği, ödeme hızı, oyun çeşitliliği, bonus adilliği, mobil kullanılabilirlik ve müşteri desteği gibi faktörleri dikkate alıyoruz. Her kumarhane, şeffaflık ve güvenilirliği sağlamak için manuel olarak incelenir ve düzenli olarak güncellenir.',
                    ],
                ],
            ],
            [
                'sort_order' => 3,
                'active' => true,
                'translations' => [
                    [
                        'locale' => 'en',
                        'question' => 'Are all bonuses safe and verified?',
                        'answer' => 'Yes, we manually verify all listed bonuses. We only publish offers from licensed and trusted casinos, ensuring that terms and wagering requirements are fair and clearly explained.',
                    ],
                    [
                        'locale' => 'ru',
                        'question' => 'Все ли бонусы безопасны и проверены?',
                        'answer' => 'Да, мы вручную проверяем все перечисленные бонусы. Мы публикуем предложения только от лицензированных и надежных казино, гарантируя, что условия и требования по ставкам являются справедливыми и четко объясненными.',
                    ],
                    [
                        'locale' => 'tr',
                        'question' => 'Tüm bonuslar güvenli ve doğrulanmış mı?',
                        'answer' => 'Evet, listelenen tüm bonusları manuel olarak doğruluyoruz. Yalnızca lisanslı ve güvenilir kumarhanelerden gelen teklifleri yayımlıyoruz ve şartların ile bahis gereksinimlerinin adil ve açıkça açıklanmasını sağlıyoruz.',
                    ],
                ],
            ],
            [
                'sort_order' => 4,
                'active' => true,
                'translations' => [
                    [
                        'locale' => 'en',
                        'question' => 'How often is the ranking updated?',
                        'answer' => 'Our rankings are updated regularly, typically once a week or whenever significant changes occur. We monitor performance, user feedback, license status, and bonus updates to keep the ratings accurate.',
                    ],
                    [
                        'locale' => 'ru',
                        'question' => 'Как часто обновляется рейтинг?',
                        'answer' => 'Наши рейтинги регулярно обновляются, обычно раз в неделю или при значительных изменениях. Мы отслеживаем производительность, отзывы пользователей, статус лицензии и обновления бонусов, чтобы рейтинги оставались точными.',
                    ],
                    [
                        'locale' => 'tr',
                        'question' => 'Sıralama ne sıklıkla güncellenir?',
                        'answer' => 'Sıralamalarımız düzenli olarak, tipik olarak haftada bir veya önemli değişiklikler olduğunda güncellenir. Puanlamaların doğru kalmasını sağlamak için performansı, kullanıcı geri bildirimlerini, lisans durumunu ve bonus güncellemelerini izliyoruz.',
                    ],
                ],
            ],
            [
                'sort_order' => 5,
                'active' => true,
                'translations' => [
                    [
                        'locale' => 'en',
                        'question' => 'What makes a casino qualify as "Top Rated"?',
                        'answer' => 'A "Top Rated" casino earns high scores across key criteria such as reliability, bonus quality, game selection, customer support, security, and user satisfaction. It must also hold a valid license and maintain a good industry reputation.',
                    ],
                    [
                        'locale' => 'ru',
                        'question' => 'Что делает казино квалифицированным как "Высокий рейтинг"?',
                        'answer' => 'Казино с "Высоким рейтингом" получает высокие оценки по ключевым критериям, таким как надежность, качество бонусов, выбор игр, служба поддержки, безопасность и удовлетворенность пользователей. Оно также должно иметь действующую лицензию и поддерживать хорошую репутацию в отрасли.',
                    ],
                    [
                        'locale' => 'tr',
                        'question' => '"En İyi Dereceli" bir kumarhaneyi ne nitelendirir?',
                        'answer' => '"En İyi Dereceli" bir kumarhane, güvenilirlik, bonus kalitesi, oyun seçimi, müşteri desteği, güvenlik ve kullanıcı memnuniyeti gibi temel kriterlerde yüksek puanlar alır. Ayrıca geçerli bir lisansa sahip olmalı ve sektörde iyi bir itibaza sahip olmalıdır.',
                    ],
                ],
            ],
        ];

        foreach ($faqs as $faqData) {
            $faq = FrequentlyAskedQuestion::create([
                'sort_order' => $faqData['sort_order'],
                'active' => $faqData['active'],
            ]);

            foreach ($faqData['translations'] as $translation) {
                $faq->translations()->create($translation);
            }
        }
    }
}
