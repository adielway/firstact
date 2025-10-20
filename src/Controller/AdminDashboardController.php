<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Repository\PizzaOrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class AdminDashboardController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_admin_dashboard')]
    public function index(UserRepository $userRepo, PizzaOrderRepository $orderRepo): Response
    {
        // ✅ Restrict access to admins only
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        // ✅ Fetch all users and pizza orders
        $users = $userRepo->findAll();
        $orders = $orderRepo->findAll();

        $totalOrders = count($orders);
        $totalUsers = count($users);

        // ✅ Determine most sold pizza
        $pizzaCount = [];
        foreach ($orders as $order) {
            $type = $order->getPizzaType();
            if (!isset($pizzaCount[$type])) {
                $pizzaCount[$type] = $order->getQuantity();
            } else {
                $pizzaCount[$type] += $order->getQuantity();
            }
        }

        arsort($pizzaCount);
        $topPizza = key($pizzaCount);
        $topSales = reset($pizzaCount);

        return $this->render('admin/dashboard.html.twig', [
            'users' => $users,
            'pizza_orders' => $orders,
            'totalUsers' => $totalUsers,
            'totalOrders' => $totalOrders,
            'topPizza' => $topPizza,
            'topSales' => $topSales,
        ]);
    }

    // ✅ Inline update route (no page reload, AJAX-based)
    #[Route('/admin/order/update', name: 'admin_order_update', methods: ['POST'])]
    public function updateOrder(Request $request, EntityManagerInterface $em, PizzaOrderRepository $orderRepo): JsonResponse
    {
        $id = $request->request->get('id');
        $field = $request->request->get('field');
        $value = $request->request->get('value');

        $order = $orderRepo->find($id);
        if (!$order) {
            return new JsonResponse(['success' => false, 'message' => 'Order not found.'], 404);
        }

        // ✅ Update a single field dynamically
        switch ($field) {
            case 'customerName':
                $order->setCustomerName($value);
                break;
            case 'pizzaType':
                $order->setPizzaType($value);
                break;
            case 'quantity':
                $order->setQuantity((int)$value);
                break;
            case 'status':
                $order->setStatus($value);
                break;
            default:
                return new JsonResponse(['success' => false, 'message' => 'Invalid field.'], 400);
        }

        $em->flush();

        return new JsonResponse(['success' => true, 'message' => 'Order updated successfully.']);
    }

    // ✅ Old edit route (kept for compatibility)
    #[Route('/admin/order/{id}/edit', name: 'admin_order_edit', methods: ['POST'])]
    public function editOrder(Request $request, PizzaOrderRepository $orderRepo, EntityManagerInterface $em, int $id): Response
    {
        $order = $orderRepo->find($id);
        if (!$order) {
            throw $this->createNotFoundException('Order not found.');
        }

        $status = $request->request->get('status');
        if ($status) {
            $order->setStatus($status);
            $em->flush();
            $this->addFlash('success', 'Order updated successfully.');
        }

        return $this->redirectToRoute('app_admin_dashboard');
    }

    // ✅ Delete route
    #[Route('/admin/order/{id}/delete', name: 'admin_order_delete', methods: ['POST'])]
    public function deleteOrder(EntityManagerInterface $em, PizzaOrderRepository $orderRepo, int $id): Response
    {
        $order = $orderRepo->find($id);
        if (!$order) {
            throw $this->createNotFoundException('Order not found.');
        }

        $em->remove($order);
        $em->flush();

        $this->addFlash('success', 'Order deleted successfully.');
        return $this->redirectToRoute('app_admin_dashboard');
    }
}
