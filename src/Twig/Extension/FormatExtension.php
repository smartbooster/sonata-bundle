<?php

namespace Smart\SonataBundle\Twig\Extension;

use Twig\Attribute\AsTwigFunction;

/**
 * @author Mathieu Ducrot <mathieu.ducrot@smartbooster.io>
 */
class FormatExtension
{
    #[AsTwigFunction(name: 'is_iso8601_datetime')]
    public function isIso8601Datetime(array|string|null $date): bool
    {
        try {
            if ($date == null || is_array($date)) {
                return false;
            }
            $dt = new \DateTime($date);
            return $dt->format(\DateTimeInterface::ATOM) === $date;
        } catch (\Exception) {
            return false;
        }
    }
}
