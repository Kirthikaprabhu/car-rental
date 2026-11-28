<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class RentalController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(): Response
    {
        return $this->render('home.html.twig');
    }
   
#[Route('/cars', name: 'car_list')]
public function cars(Request $request): Response
{
    $q = $request->query->get('q', '');
    $type = $request->query->get('type', '');

    $cars = [
        [
            'id' => 1,
            'name' => 'Toyota Innova Crysta',
            'type' => 'MPV',
            'seats' => 7,
            'fuel' => 'Diesel',
            'transmission' => 'Automatic',
            'price' => 3500,
            'image' => '/images/innova.jpg',
        ],
        [
            'id' => 2,
            'name' => 'Hyundai Creta',
            'type' => 'SUV',
            'seats' => 5,
            'fuel' => 'Petrol',
            'transmission' => 'Automatic',
            'price' => 2500,
           'image' => '/images/creta.jpg',


        ],
        [
            'id' => 3,
            'name' => 'Maruti Swift',
            'type' => 'Hatchback',
            'seats' => 5,
            'fuel' => 'Petrol',
            'transmission' => 'Manual',
            'price' => 1500,
            'image' => '/images/swift.jpg',


        ],
        [
            'id' => 4,
            'name' => 'Tata Nexon',
            'type' => 'SUV',
            'seats' => 5,
            'fuel' => 'Diesel',
            'transmission' => 'Manual',
            'price' => 2200,
            'image' => '/images/nexon.jpg',

        ],
    ];

    if ($q !== '') {
        $cars = array_filter($cars, function ($car) use ($q) {
            return stripos($car['name'], $q) !== false;
        });
    }

    if ($type !== '') {
        $cars = array_filter($cars, function ($car) use ($type) {
            return $car['type'] === $type;
        });
    }

    return $this->render('cars.html.twig', [
        'cars' => $cars,
        'q' => $q,
        'type' => $type,
    ]);
}

    #[Route('/my-bookings', name: 'my_bookings')]
    public function myBookings(Request $request): Response
    {
        return $this->render('bookings.html.twig', [
            'bookings' => $request->getSession()->get('bookings', []),
        ]);
    }
    #[Route('/book/{id}', name: 'book_car', methods: ['GET', 'POST'])]
public function book(int $id, Request $request): Response
{
    $cars = [
        1 => ['id' => 1, 'name' => 'Toyota Innova Crysta', 'price' => 3500],
        2 => ['id' => 2, 'name' => 'Hyundai Creta', 'price' => 2500],
        3 => ['id' => 3, 'name' => 'Maruti Swift', 'price' => 1500],
        4 => ['id' => 4, 'name' => 'Tata Nexon', 'price' => 2200],
    ];

    if (!isset($cars[$id])) {
        throw $this->createNotFoundException('Car not found');
    }

    $car = $cars[$id];

    if ($request->isMethod('POST')) {
        $name = $request->request->get('name');
        $phone = $request->request->get('phone');
        $pickup = $request->request->get('pickup');
        $returnDate = $request->request->get('return');

        if ($name && $phone && $pickup && $returnDate) {
            $start = new \DateTime($pickup);
            $end = new \DateTime($returnDate);

            if ($end <= $start) {
                $this->addFlash('error', 'Return date must be after pickup date.');

                return $this->redirectToRoute('book_car', ['id' => $id]);
            }

            $days = $start->diff($end)->days;
            $total = $days * $car['price'];

            $booking = [
                'car' => $car,
                'name' => $name,
                'phone' => $phone,
                'pickup' => $pickup,
                'return' => $returnDate,
                'days' => $days,
                'total' => $total,
            ];

            $session = $request->getSession();
            $bookings = $session->get('bookings', []);
            $bookings[] = $booking;
            $session->set('bookings', $bookings);

            $this->addFlash('success', 'Your car booking is confirmed!');

            return $this->redirectToRoute('my_bookings');
        }
    }

    return $this->render('book.html.twig', [
        'car' => $car,
    ]);
}
}