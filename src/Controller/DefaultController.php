<?php

namespace App\Controller;

use App\Model\Vacancy\Entity\Vacancy;
use App\Model\Vacancy\Entity\VacancyRepository;
use App\Model\Vacancy\UseCase\ChangeStatus\ChangeStatusCommand;
use App\Model\Vacancy\UseCase\ChangeStatus\ChangeStatusCommandHandler;
use App\Model\Vacancy\UseCase\Create\CreateVacancyCommand;
use App\Model\Vacancy\UseCase\Create\CreateVacancyCommandHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class DefaultController extends AbstractController
{
    public function __construct(private readonly VacancyRepository $repository)
    {
    }

    #[Route('/vacancies', name: 'vacancies', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $vacancies = array_map(static fn($vacancy) => [
            'id'      => $vacancy->getId()->getValue(),
            'title'   => $vacancy->getTitle(),
            'status'  => $vacancy->getStatus(),
            'company' => [
                'id'     => $vacancy->getCompany()->getId()->getValue(),
                'name'   => $vacancy->getCompany()->getName(),
                'status' => $vacancy->getCompany()->getStatus()->getValue(),
            ],
        ], $this->repository->findAll());

        return new JsonResponse($vacancies, Response::HTTP_CREATED);
    }

    #[Route('/vacancy/show/{id}', name: 'vacancy_show', methods: ['GET'])]
    public function show(Vacancy $vacancy): JsonResponse
    {
        $apiVacancy = [
            'id'      => $vacancy->getId()->getValue(),
            'title'   => $vacancy->getTitle(),
            'status'  => $vacancy->getStatus(),
            'company' => [
                'id'     => $vacancy->getCompany()->getId()->getValue(),
                'name'   => $vacancy->getCompany()->getName(),
                'status' => $vacancy->getCompany()->getStatus()->getValue(),
            ],
        ];

        return new JsonResponse($apiVacancy, Response::HTTP_CREATED);
    }

    #[Route('/vacancy/create', name: 'vacancy_create', methods: ['POST'])]
    public function create(
        #[MapRequestPayload] CreateVacancyCommand $command,
        CreateVacancyCommandHandler $handler
    ): JsonResponse {
        try {
            $handler->handle($command);
        } catch (\Throwable $e) {
            return new JsonResponse([$e->getMessage()], Response::HTTP_OK);
        }

        return new JsonResponse('Ok', Response::HTTP_CREATED);
    }

    #[Route('/vacancy/change_status', name: 'vacancy_change_status', methods: ['POST'])]
    public function changeStatus(
        Request $request,
        #[MapRequestPayload] ChangeStatusCommand $command,
        ChangeStatusCommandHandler $handler
    ): JsonResponse {
        try {
            $handler->handle($command);
        } catch (\Throwable $e) {
            return new JsonResponse([$e->getMessage()], Response::HTTP_OK);
        }

        $vacancy = $this->repository->get($command->vacancyId);

        $apiVacancy = [
            'id'      => $vacancy->getId()->getValue(),
            'title'   => $vacancy->getTitle(),
            'status'  => $vacancy->getStatus(),
            'company' => [
                'id'     => $vacancy->getCompany()->getId()->getValue(),
                'name'   => $vacancy->getCompany()->getName(),
                'status' => $vacancy->getCompany()->getStatus()->getValue(),
            ],
        ];

        return new JsonResponse($apiVacancy, Response::HTTP_CREATED);
    }
}
