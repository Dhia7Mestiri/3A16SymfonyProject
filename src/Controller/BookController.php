<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Author;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/book')]
class BookController extends AbstractController
{
    // List all books
    #[Route('/list', name: 'book_list')]
public function list(ManagerRegistry $mr, Request $req, BookRepository $bookRepo): Response
{
    $title = $req->query->get('title');
    $category = $req->query->get('category');

    if ($title) {
        $books = $bookRepo->findByTitle($title);
    } elseif ($category) {
        $books = $bookRepo->findByCategory($category);
    } else {
        $books = $bookRepo->findAll();
    }

    return $this->render('book/list.html.twig', [
        'books' => $books,
        'title' => $title,
        'category' => $category
    ]);
}


    // Add new book
    #[Route('/insert', name: 'book_insertBook')]
    public function insert(EntityManagerInterface $em, Request $request): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($book);
            $em->flush();

            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/form.html.twig', [
            'bookForm' => $form
        ]);
    }

    // Update book
    #[Route('/update/{id}', name: 'book_updateBook')]
    public function update(EntityManagerInterface $em, Request $request, $id): Response
    {
        $book = $em->getRepository(Book::class)->find($id);
        if (!$book) {
            throw $this->createNotFoundException('Livre non trouvé');
        }

        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($book);
            $em->flush();

            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/form.html.twig', [
            'bookForm' => $form
        ]);
    }

    // Delete book
    #[Route('/delete/{id}', name: 'book_delete')]
    public function delete(EntityManagerInterface $em, $id): Response
    {
        $book = $em->getRepository(Book::class)->find($id);
        if ($book) {
            $em->remove($book);
            $em->flush();
        }

        return $this->redirectToRoute('book_list');
    }

    




    //  Search books by category
    #[Route('/searchCategory', name: 'book_searchByCategory')]
    public function searchByCategory(Request $req, BookRepository $bookRepo): Response
    {
        $category = $req->query->get('category');
        $books = $category ? $bookRepo->findByCategory($category) : $bookRepo->findAll();

        return $this->render('book/list.html.twig', [
            'books' => $books,
            'category' => $category
        ]);
    }

    // Books published between dates
    #[Route('/betweenDates', name: 'book_betweenDates')]
    public function betweenDates(Request $req, BookRepository $bookRepo): Response
    {
        $start = $req->query->get('start', '2014-01-01');
        $end = $req->query->get('end', '2018-12-31');

        $books = $bookRepo->findBetweenDates(new \DateTime($start), new \DateTime($end));

        return $this->render('book/list.html.twig', [
            'books' => $books,
            'start' => $start,
            'end' => $end
        ]);
    }
}
