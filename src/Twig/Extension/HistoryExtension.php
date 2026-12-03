<?php

namespace Smart\SonataBundle\Twig\Extension;

use Twig\Attribute\AsTwigFunction;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @author Mathieu Ducrot <mathieu.ducrot@smartbooster.io>
 */
class HistoryExtension
{
    private TranslatorInterface $translator;

    #[AsTwigFunction(name: 'history_get_row_icon_name')]
    public function getRowIconName(array $row): ?string
    {
        if (isset($row['success'])) {
            return 'check';
        } elseif (!isset($row['code'])) {
            return null;
        }

        return match ($row['code']) {
            'email.sent' => 'envelope',
            'crt' => 'plus',
            'upd' => 'pencil',
            'arc' => 'archive-box',
            'stripe' => 'stripe',
            'api' => 'abbr-api',
            'import' => 'arrow-up-tray',
            'cron' => 'cog',
            default => null,
        };
    }

    #[AsTwigFunction(name: 'history_get_row_icon_class')]
    public function getRowIconClass(array $row): string
    {
        if (isset($row['success'])) {
            return 'bg-success';
        }

        return match ($row['code']) {
            'email.sent', 'upd', 'int' => 'bg-info',
            'crt', 'import' => 'bg-success',
            'arc' => 'bg-warning',
            'ext' => 'bg-neutral',
            'err' => 'bg-danger',
            'stripe' => 'bg-indigo-500',
            default => 'bg-neutral-light',
        };
    }

    #[AsTwigFunction(name: 'history_get_row_icon_prefix')]
    public function getRowIconPrefix(array $row): ?string
    {
        if (!isset($row['code'])) {
            return 'heroicons';
        }

        return match ($row['code']) {
            'stripe' => 'bxl',
            'api' => 'gravity-ui',
            default => 'heroicons',
        };
    }

    #[AsTwigFunction(name: 'history_get_row_title')]
    public function getRowTitle(array $row, string $domain = 'messages'): ?string
    {
        $codeTitle = $this->translator->trans('history.' . ($row['code'] ?? null), [], $domain);
        $toReturn = $row['title'] ?? null;

        if (!isset($row['code'])) {
            return $toReturn;
        }

        $toReturn = match ($row['code']) {
            'email.sent', 'import' => $codeTitle . ($toReturn !== null ? (' : ' . $toReturn) : ''),
            'crt', 'upd', 'arc' => $codeTitle,
            default => $toReturn,
        };

        return $toReturn;
    }

    public function setTranslator(TranslatorInterface $translator): void
    {
        $this->translator = $translator;
    }
}
