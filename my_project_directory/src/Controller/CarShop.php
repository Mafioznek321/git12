<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\OrdersRepository;
use App\Repository\CarsRepository;

final class CarShop extends AbstractController
{
    #[Route('/clientlist', name: 'clientlist')]
    public function clientlist(OrdersRepository $ordersRepository): Response
    {
        $orders = $ordersRepository->createQueryBuilder('o')
            ->select('u.name', 'count(o.id) as k')
            ->join('o.users', 'u')
            ->groupBy('u.id')
            ->getQuery()
            ->getResult();
        return $this->render('carshop/clientlist.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/carbounty', name: 'carbounty')]
    public function carbounty(OrdersRepository $ordersRepository): Response
    {
        $orders = $ordersRepository->createQueryBuilder('o')
            ->select('SUM(c.price) as sum', 'u.name')
            ->join('o.cars', 'c')
            ->join('o.users', 'u')
            ->groupBy('o.id')
            ->getQuery()
            ->getResult();
        return $this->render('carshop/bountyclients.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/carsale', name: 'carsale')]
    public function carsale(OrdersRepository $ordersRepository): Response
    {
        $orders = $ordersRepository->createQueryBuilder('o')
            ->select('SUM(c.price) as sum', 'u.name')
            ->join('o.cars', 'c')
            ->join('o.users', 'u')
            ->orderBy('SUM(c.price)', 'DESC')
            ->groupBy('u.id')
            ->getQuery()
            ->setMaxResults(3)
            ->getResult();
        return $this->render('carshop/bountyclients.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/avg', name: 'avg')]
    public function avg(OrdersRepository $ordersRepository): Response
    {
        $orders = $ordersRepository->createQueryBuilder('o')
            ->select('AVG(c.price) as avg', 'u.name')
            ->join('o.cars', 'c')
            ->join('o.users', 'u')
            ->orderBy('AVG(c.price)', 'DESC')
            ->groupBy('u.id')
            ->getQuery()
            ->getResult();
        return $this->render('carshop/avg.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/expensive', name: 'expensive')]
    public function expensive(CarsRepository $carsRepository): Response
    {
        $cars = $carsRepository->createQueryBuilder('c')
            ->select('c.price', 'c.name')
            ->orderBy('c.price', 'DESC')
            ->groupBy('c.id')
            ->getQuery()
            ->setMaxResults(1)
            ->getResult();
        return $this->render('carshop/expensive.html.twig', [
            'cars' => $cars,
        ]);
    }
}