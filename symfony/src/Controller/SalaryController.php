<?php

namespace App\Controller;

use App\Entity\Salary;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/salaries')]
class SalaryController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $salaries = $this->em->getRepository(Salary::class)->findAll();
        $data = array_map(fn(Salary $s) => $s->toArray(), $salaries);
        return new JsonResponse($data);
    }

    #[Route('', methods: ['POST'])]
    public function store(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $salary = new Salary();
        $salary->setEmployeeName($data['employee_name'])
            ->setAmount($data['amount'])
            ->setPaidAt(new \DateTime($data['paid_at']));

        $this->em->persist($salary);
        $this->em->flush();

        return new JsonResponse($salary->toArray(), Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $salary = $this->em->getRepository(Salary::class)->find($id);
        if (!$salary) {
            return new JsonResponse(null, Response::HTTP_NOT_FOUND);
        }
        return new JsonResponse($salary->toArray());
    }

    #[Route('/{id}', methods: ['PATCH'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $salary = $this->em->getRepository(Salary::class)->find($id);
        if (!$salary) {
            return new JsonResponse(null, Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);
        if (isset($data['employee_name'])) {
            $salary->setEmployeeName($data['employee_name']);
        }
        if (isset($data['amount'])) {
            $salary->setAmount($data['amount']);
        }
        if (isset($data['paid_at'])) {
            $salary->setPaidAt(new \DateTime($data['paid_at']));
        }

        $this->em->flush();
        return new JsonResponse($salary->toArray());
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function destroy(int $id): JsonResponse
    {
        $salary = $this->em->getRepository(Salary::class)->find($id);
        if (!$salary) {
            return new JsonResponse(null, Response::HTTP_NOT_FOUND);
        }

        $this->em->remove($salary);
        $this->em->flush();
        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
