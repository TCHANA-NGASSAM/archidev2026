<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request): Response
    {


    //Get param
    // url

    $query = $request->query->get('');



    //post
    $data = $request->request->get('email');


    //Authorisation

    $token = $request->headers->get('Authorization');


    //fichier

    $file = $request->files->get('photo');


    //reponse simple

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);

        // reponse json
    return $this->json([
       'success' => true,
        'data' => $articles
    ]);

    }


    

    #[Route('/toto/{slug}', name: 'app_toto')]
    public function toto(string $slug): Response
    {
        return $this->render('toto/index.html.twig', []);
    }
}

