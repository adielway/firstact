<?php

namespace App\Controller;

use App\Entity\PizzaOrder;
use App\Form\PizzaOrderType;
use App\Repository\PizzaOrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pizza/order')]
final class PizzaOrderController extends AbstractController
{
    #[Route(name: 'app_pizza_order_index', methods: ['GET'])]
    public function index(PizzaOrderRepository $pizzaOrderRepository): Response
    {
        return $this->render('pizza_order/index.html.twig', [
            'pizza_orders' => $pizzaOrderRepository->findAll(),
        ]);
    }

 #[Route('/new', name: 'app_pizza_order_new', methods: ['GET', 'POST'])]
public function new(Request $request, EntityManagerInterface $entityManager): Response
{
    $pizzaOrder = new PizzaOrder();

    $user = $this->getUser();

    if ($user) {
        if (method_exists($user, 'getNickname') && $user->getNickname()) {
            $pizzaOrder->setCustomerName($user->getNickname());
        } else {
            $pizzaOrder->setCustomerName($user->getEmail());
        }
    }

    $pizzaOrder->setStatus('');

    
    $form = $this->createForm(PizzaOrderType::class, $pizzaOrder, [
        'is_user_logged_in' => (bool) $user,
    ]);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
       if ($pizzaOrder->getOrderTime() === null) {
    $pizzaOrder->setOrderTime(new \DateTimeImmutable('now', new \DateTimeZone('Asia/Manila')));
}

        $entityManager->persist($pizzaOrder);
        $entityManager->flush();

        return $this->redirectToRoute('app_pizza_order_index');
    }

    return $this->render('pizza_order/new.html.twig', [
        'pizza_order' => $pizzaOrder,
        'form' => $form,
    ]);
}



    #[Route('/{id}', name: 'app_pizza_order_show', methods: ['GET'])]
    public function show(PizzaOrder $pizzaOrder): Response
    {
        return $this->render('pizza_order/show.html.twig', [
            'pizza_order' => $pizzaOrder,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_pizza_order_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, PizzaOrder $pizzaOrder, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PizzaOrderType::class, $pizzaOrder);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_pizza_order_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pizza_order/edit.html.twig', [
            'pizza_order' => $pizzaOrder,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_pizza_order_delete', methods: ['POST'])]
    public function delete(Request $request, PizzaOrder $pizzaOrder, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$pizzaOrder->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($pizzaOrder);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_pizza_order_index', [], Response::HTTP_SEE_OTHER);
    }
}
