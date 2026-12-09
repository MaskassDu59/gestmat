<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Repository\MaterielRepository;
use App\Form\MaterielType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/materiels')]
class MaterielController extends AbstractController
{
    #[Route('', name: 'app_materiel_index', methods: ['GET'])]
    public function index(Request $request, MaterielRepository $repository): Response
    {
        $q = trim((string) $request->query->get('q', ''));

        return $this->render('materiel/index.html.twig', [
            'materiels' => $repository->findAvecCategorie($q),
            'q' => $q,
        ]);
    }

    #[Route('/categorie/{id}', name: 'app_materiel_categorie', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function categorie(Categorie $categorie): Response
    {
        return $this->render('materiel/categorie.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    #[Route('/{id}', name: 'app_materiel_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }

    #[Route('/nouveau', name: 'app_materiel_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $materiel = new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($materiel);
            $em->flush();
            $this->addFlash('success', 'Le matériel a bien été ajouté.');
            return $this->redirectToRoute('app_materiel_index');
        }

        return $this->render('materiel/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}/supprimer', name: 'app_materiel_delete', methods: ['POST'])]
    public function delete(Materiel $materiel, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $materiel->getId(), $request->request->get('_token'))) {
            $em->remove($materiel);
            $em->flush();
            $this->addFlash('success', 'Le matériel a bien été supprimé.');
        }
        return $this->redirectToRoute('materiel_index');
    }
}