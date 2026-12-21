<?php

namespace App\Security\Voter;

use App\Entity\Employe;
use App\Entity\Projet;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class ProjetVoter extends Voter
{
    public const ACCESS = 'PROJET_ACCESS';

    // Le voter ne s'occupe que de l'attribut PROJET_ACCESS sur un Projet
    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::ACCESS && $subject instanceof Projet;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        // Utilisateur non connecté : accès refusé
        if (!$user instanceof Employe) {
            return false;
        }

        // Le chef de projet a accès à tous les projets
        if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            return true;
        }

        // Les autres : seulement s'ils font partie des employés du projet
        /** @var Projet $subject */
        return $subject->getEmployes()->contains($user);
    }
}