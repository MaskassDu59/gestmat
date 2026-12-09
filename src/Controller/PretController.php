<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Entity\Pret;
use App\Form\PretType;
use App\Repository\PretRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class PretController extends AbstractController
{
    #[Route('/materiel/{id}/preter', name: 'app_pret_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function new(Materiel $materiel, Request $request, EntityManagerInterface $em): Response
    {
        if (!$materiel->estDisponible()) {
            $this->addFlash('danger', 'Ce matériel est déjà emprunté.');
            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        $pret = new Pret();
        $pret->setMateriel($materiel);
        $pret->setDateDebut(new \DateTimeImmutable('today')); // fixée par le contrôleur

        $form = $this->createForm(PretType::class, $pret);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($pret);
            $em->flush();
            $this->addFlash('success', 'Le prêt a bien été enregistré.');
            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('pret/new.html.twig', ['form' => $form, 'materiel' => $materiel]);
    }

    #[Route('/pret/{id}/retour', name: 'app_pret_retour', methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function retour(Pret $pret, Request $request, EntityManagerInterface $em): Response
    {
        if (
            $this->isCsrfTokenValid('retour' . $pret->getId(), $request->request->get('_token'))
            && $pret->getDateRetour() === null
        ) {
            $pret->setDateRetour(new \DateTimeImmutable('today'));
            $em->flush();
            $this->addFlash('success', 'Le retour a bien été enregistré.');
        }
        return $this->redirectToRoute('materiel_show', ['id' => $pret->getMateriel()->getId()]);
    }

    #[Route('/prets', name: 'app_pret_index', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function index(PretRepository $repo): Response
    {
        return $this->render('pret/index.html.twig', [
            'prets' => $repo->findBy(['emprunteur' => $this->getUser()], ['dateDebut' => 'DESC']),
        ]);
    }
}
