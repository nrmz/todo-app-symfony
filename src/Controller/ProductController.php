<?php

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProductRepository;
use App\Form\ProductType;

final class ProductController extends AbstractController
{
    #[Route('/products', name: 'product_index')]
    public function index(ProductRepository $repository): Response
    {
        $products = $repository->findAll();
        return $this->render('product/index.html.twig', [
            'controller_name' => 'ProductController',
            'products' => $products,
        ]);
    }

    #[Route('/products/{id<\d+>}', name: 'product_show')]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', [
            'controller_name' => 'ProductController',
            'product' => $product
        ]);
    }

    #[Route('/products/new', name: 'product_new')]
    public function add(Request $request, EntityManagerInterface $manager): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $manager->persist($product);
            $manager->flush();
            $this->addFlash('notice', 'Product created successfully.');
            return $this->redirectToRoute('product_show', ['id' => $product->getId()]);
        }
        return $this->render('product/new.html.twig', [
            'controller_name' => 'ProductController',
            'form' => $form
        ]);
    }

    #[Route('/product/{id<\d+>}/edit', name: 'product_edit')]
    public function edit(Product $product, Request $request, EntityManagerInterface $manager): Response
    {
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $manager->persist($product);
            $manager->flush();
            $this->addFlash('notice', 'Product updated successfully.');
            return $this->redirectToRoute('product_show', ['id' => $product->getId()]);
        }
        return $this->render('product/edit.html.twig', [
            'controller_name' => 'ProductController',
            'form' => $form
        ]);
    }

    #[Route('/product/{id<\d+>}/delete', name: 'product_delete')]
    public function delete(Product $product, Request $request, EntityManagerInterface $manager): Response
    {
        if($request->isMethod('POST')) {
            $manager->remove($product);
            $manager->flush();
            $this->addFlash('notice', 'Product deleted successfully.');
            return $this->redirectToRoute('product_index');
        }
        return $this->render('product/delete.html.twig', [
            'controller_name' => 'ProductController',
            'id' => $product->getId(),
        ]);
    }
}
