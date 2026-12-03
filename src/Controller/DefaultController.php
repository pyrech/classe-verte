<?php

namespace App\Controller;

use App\Content;
use App\EstCeQueCEst;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(EstCeQueCEst $estCeQueCEst, string $kernelProjectDir): Response
    {
        $content = new Content($estCeQueCEst->bientotLaClasseVerte());

        return $this->render('default/index.html.twig', [
            'title' => $content->getTitle(),
            'subtitle' => $content->getSubtitle(),
            'start' => $estCeQueCEst->getStart(),
            'now' => new \DateTime(),
            'script_version' => hash_file('xxh3', $kernelProjectDir . '/public/script.js'),
            'style_version' => hash_file('xxh3', $kernelProjectDir . '/public/style.css'),
        ]);
    }

    #[Route('/api', name: 'api')]
    public function api(EstCeQueCEst $estCeQueCEst): JsonResponse
    {
        $content = new Content($estCeQueCEst->bientotLaClasseVerte());
        $start = $estCeQueCEst->getStart();

        return $this->json([
            // Like the counter of the homepage, only until the classe verte begins
            'start' => new \DateTimeImmutable() < $start ? $start->format(\DATE_ATOM) : null,
            'subtitle' => $content->getSubtitle(),
            'title' => $content->getTitle(),
        ]);
    }
}
