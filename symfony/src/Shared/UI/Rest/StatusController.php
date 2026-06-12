<?php

declare(strict_types=1);

namespace App\Shared\UI\Rest;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StatusController
{
    #[Route(
        path: '/status',
        name: 'api_v1_status',
        methods: ['GET']
    )]
    public function statusAction(): Response
    {
        return new JsonResponse(['status' => 'ok'], Response::HTTP_OK);
    }
}
