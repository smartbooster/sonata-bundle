<?php

namespace Smart\SonataBundle\Repository;

use Doctrine\ORM\EntityRepository;
use Smart\SonataBundle\Entity\Parameter;

/**
 * @author Mathieu Ducrot <mathieu.ducrot@smartbooster.io>
 *
 * @extends EntityRepository<Parameter>
 */
class ParameterRepository extends EntityRepository
{
    /**
     * @return Parameter[]
     */
    public function findAllByCode(): array
    {
        return $this->createQueryBuilder('p', 'p.code')
            ->getQuery()
            ->getResult()
        ;
    }
}
