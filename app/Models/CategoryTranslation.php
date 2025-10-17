<?php

namespace App\Models;

use App\Observers\CategoryTranslationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(CategoryTranslationObserver::class)]
class CategoryTranslation extends Model
{
    protected $fillable = [
        'category_id',
        'locale',
        'name',
        'slug',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getDynamicNameAttribute()
    {
        $year = date('Y');

        // Localized month names
        $months = [
            'en' => [
                'full' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                'short' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            ],
            'ru' => [
                'full' => ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'],
                'short' => ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл', 'Авг', 'Сен', 'Окт', 'Ноя', 'Дек'],
            ],
            'tr' => [
                'full' => ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'],
                'short' => ['Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara'],
            ],
        ];

        $currentMonth = (int) date('n') - 1; // 0-based
        $monthName = $months[$this->locale]['full'][$currentMonth] ?? date('F');
        $monthShort = $months[$this->locale]['short'][$currentMonth] ?? date('M');

        $replacements = [
            '{{year}}' => $year,
            '{{month}}' => $monthName,
            '{{month_short}}' => $monthShort,
            '{{day}}' => date('d'),
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $this->getAttribute('name'));
    }

    public function getDynamicSlugAttribute()
    {
        $year = date('Y');

        // Localized month names for slugs (lowercase, transliterated)
        $months = [
            'en' => [
                'full' => ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'],
                'short' => ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'],
            ],
            'ru' => [
                'full' => ['yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun', 'iyul', 'avgust', 'sentyabr', 'oktyabr', 'noyabr', 'dekabr'],
                'short' => ['yan', 'fev', 'mar', 'apr', 'may', 'iyn', 'iyl', 'avg', 'sen', 'okt', 'noy', 'dek'],
            ],
            'tr' => [
                'full' => ['ocak', 'subat', 'mart', 'nisan', 'mayis', 'haziran', 'temmuz', 'agustos', 'eylul', 'ekim', 'kasim', 'aralik'],
                'short' => ['oca', 'sub', 'mar', 'nis', 'may', 'haz', 'tem', 'agu', 'eyl', 'eki', 'kas', 'ara'],
            ],
        ];

        $currentMonth = (int) date('n') - 1; // 0-based
        $monthName = $months[$this->locale]['full'][$currentMonth] ?? date('F');
        $monthShort = $months[$this->locale]['short'][$currentMonth] ?? date('M');

        $replacements = [
            '{{year}}' => $year,
            '{{month}}' => $monthName,
            '{{month_short}}' => $monthShort,
            '{{day}}' => date('d'),
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $this->getAttribute('slug'));
    }
}
