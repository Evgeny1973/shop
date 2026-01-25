<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DefaultController extends AbstractController
{
    #[Route('/company/create', name: 'company_create', methods: ['POST'])]
    public function index(): Response
    {
        return new Response('Ok');
    }
}
