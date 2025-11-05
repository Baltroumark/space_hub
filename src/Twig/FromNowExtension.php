<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Moment\Moment;

class FromNowExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('fromNow', [$this, 'fromNow']),
        ];
    }

    public function fromNow(\DateTimeInterface $date, ?string $locale = 'fr_FR'): string
    {
        Moment::setLocale($locale);
        $moment = new Moment($date->format('Y-m-d H:i:s'));
        return $moment->fromNow()->getRelative();
    }
}
