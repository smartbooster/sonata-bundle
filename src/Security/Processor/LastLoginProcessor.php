<?php

namespace Smart\SonataBundle\Security\Processor;

use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Smart\SonataBundle\Security\LastLoginInterface;

/**
 * @author Mathieu Ducrot <mathieu.ducrot@smartbooster.io>
 */
class LastLoginProcessor
{
    /**
     * @param EntityManagerInterface $em
     */
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /**
     * @param LastLoginInterface|mixed $object
     *
     * @return void
     */
    public function process($object)
    {
        if (!$object instanceof LastLoginInterface) {
            return;
        }

        $object->setLastLogin(new DateTime());
        $this->em->persist($object);
        $this->em->flush();
    }
}
