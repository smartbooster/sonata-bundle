<?php

namespace Smart\SonataBundle\Security\EventSubscriber;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Smart\CoreBundle\EventListener\HistoryDoctrineListener;
use Smart\SonataBundle\Security\LastLoginInterface;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\Security\Http\Event\InteractiveLoginEvent;
use Symfony\Component\Security\Http\Event\SwitchUserEvent;
use Symfony\Component\Security\Http\SecurityEvents;
use Smart\SonataBundle\Security\Processor\LastLoginProcessor;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @author Mathieu Ducrot <mathieu.ducrot@smartbooster.io>
 */
class SecuritySubscriber
{
    /**
     * @param LastLoginProcessor $lastLoginProcessor
     */
    public function __construct(private readonly LastLoginProcessor $lastLoginProcessor, private readonly TranslatorInterface $translator, private readonly HistoryDoctrineListener $historyListener)
    {
    }

    /**
     * @param InteractiveLoginEvent $event
     *
     * @return void
     */
    #[AsEventListener(event: SecurityEvents::INTERACTIVE_LOGIN)]
    public function onInteractiveLogin(InteractiveLoginEvent $event)
    {
        $token = $event->getAuthenticationToken();

        $user = $token->getUser();

        if (!$user instanceof LastLoginInterface) {
            return;
        }

        // Impersonnate user must not update last_login date
        if ($event->getRequest()->query->get('switch_user') !== null) {
            return;
        }

        $this->historyListener->disable();
        $this->lastLoginProcessor->process($user);
    }

    /**
     * @param SwitchUserEvent $event
     *
     * @return void
     */
    #[AsEventListener(event: SecurityEvents::SWITCH_USER)]
    public function onSwitchUser(SwitchUserEvent $event)
    {
        /** @var Session $session */
        $session = $event->getRequest()->getSession();
        $flashBag = $session->getFlashBag();

        if ($event->getRequest()->query->get('_switch_user') == '_exit') {
            $flashBag->add('sonata_flash_success', $this->translator->trans('impersonate.exit_message'));
        } else {
            $flashBag->add('sonata_flash_success', $this->translator->trans('impersonate.switch_message'));
        }
    }
}
