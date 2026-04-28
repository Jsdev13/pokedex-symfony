<?php

namespace App\Controller;

use App\Entity\Pokemon; 
use App\Repository\PokemonRepository;
use Doctrine\ORM\EntityManagerInterface; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request; 
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PokedexController extends AbstractController
{
    #[Route('/pokedex', name: 'app_pokedex')]
    public function index(PokemonRepository $pokemonRepository): Response
    {
        $pokemons = $pokemonRepository->findAll();
        return $this->render('pokedex/index.html.twig', [
            'pokemons' => $pokemons,
        ]);
    }

    #[Route('/pokedex/ajouter', name: 'app_pokedex_ajouter')]
     public function ajouter(Request $request, EntityManagerInterface $entityManager): Response
    {
    if ($request->isMethod('POST')) {
        $pokemon = new Pokemon();
        $pokemon->setName($request->request->get('nom'));

        $imageFile = $request->files->get('image-file');

        if ($imageFile) {
            $newFilename = uniqid() . '.' . $imageFile->guessExtension();

            try {
                $imageFile->move(
                    $this->getParameter('kernel.project_dir') . '/public/uploads',
                    $newFilename
                );

                $pokemon->setImageUrl($newFilename);
                
            } catch (FileException $e) {
            }
        } else {
            $pokemon->setImageUrl('default.png'); 
        }

        $entityManager->persist($pokemon);
        $entityManager->flush();

        return $this->redirectToRoute('app_pokedex');
    }

        return $this->render('pokedex/ajouter.html.twig');
    }
}