<?php

namespace App\Controller;

use App\Entity\PizzaOrder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(): Response
    {
        return $this->render('cart/index.html.twig');
    }

    #[Route('/checkout', name: 'app_checkout', methods: ['GET', 'POST'])]
    public function checkout(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $customerName = $request->request->get('customerName');
            $address = $request->request->get('address');
            $cartData = json_decode($request->request->get('cartData'), true);

            if (!$cartData || empty($cartData)) {
                $this->addFlash('error', 'Your cart is empty!');
                return $this->redirectToRoute('app_cart');
            }

            foreach ($cartData as $itemName => $item) {
                $order = new PizzaOrder();
                $order->setCustomerName($customerName);
                $order->setAddress($address);
                $order->setPizzaType($itemName);
                $order->setQuantity($item['qty']);
                $order->setStatus('Pending');

                $em->persist($order);
            }

            $em->flush();

            $this->addFlash('success', '✅ Your order has been placed successfully!');
            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('cart/checkout.html.twig');
    }
}
