<?php

namespace App\Controller;

use App\Entity\Employe;
use App\Form\RegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/bienvenue', name: 'app_bienvenue')]
    public function bienvenue(): Response
    {
        return $this->render('security/bienvenue.html.twig');
    }

    #[Route('/inscription', name: 'app_register')]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $employe = new Employe();
        // Valeurs par défaut demandées par l'énoncé
        $employe->setContrat('CDI');
        $employe->setDateEntree(new \DateTime());

        $form = $this->createForm(RegistrationType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // On hache le mot de passe saisi avant de l'enregistrer
            $plainPassword = $form->get('plainPassword')->getData();
            $employe->setPassword($hasher->hashPassword($employe, $plainPassword));

            $em->persist($employe);
            $em->flush();

            return $this->redirectToRoute('app_home');
        }

        return $this->render('security/register.html.twig', [
            'form' => $form,
        ]);
    }

    
    #[Route('/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Si l'utilisateur est déjà connecté, on l'envoie vers les projets
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('security/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $authenticationUtils->getLastAuthenticationError(),
        ]);
    }

    #[Route('/deconnexion', name: 'app_logout')]
    public function logout(): void
    {
        // Ce code n'est jamais exécuté : Symfony intercepte cette route (voir security.yaml)
        throw new \LogicException('Intercepté par le firewall.');
    }
}