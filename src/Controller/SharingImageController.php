<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Registered in dev alone: only bin/render-sharing-image photographs it.
 */
final class SharingImageController extends AbstractController
{
    #[Route('/sharing-image', name: 'app_sharing_image', methods: ['GET'], env: 'dev')]
    public function __invoke(): Response
    {
        return $this->render('sharing-image.html.twig');
    }
}
