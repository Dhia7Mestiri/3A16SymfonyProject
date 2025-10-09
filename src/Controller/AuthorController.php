<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    private $authors;
    public function __construct()
    {
        $this->authors = array(
            array('id' => 1, 'picture' => '/images/Victor-Hugo.jpg', 'username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com ', 'nb_books' => 100),
            array('id' => 2, 'picture' => '/images/william-shakespeare.jpeg', 'username' => ' William Shakespeare', 'email' =>  ' william.shakespeare@gmail.com', 'nb_books' => 200),
            array('id' => 3, 'picture' => '/images/Taha_Hussein.jpg', 'username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),
        );
    }

    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }


    #[Route('/list', name: 'author_list')]
    public function authorList(): Response
    {
        return $this->render('author/list.html.twig', [
            'authors' => $this->authors,
        ]);
    }

    //serach by id
    public function serchById($id): null|array
    {
        foreach ($this->authors as $author) {
            if ($author['id'] == $id) {
                return $author;
            }
        }
        return null;
    }

    #[Route('/authorDetails/{id}', name: 'author_authorDetails')]
    public function authorDetails($id): Response
    {
        $auth = $this->serchById($id);

        return $this->render('author/showAuthor.html.twig', [
            'auth' => $auth
        ]);
    }



    //  CRUD WITH DATABASE

    #[Route('/authors', name: 'author_getAuthors')]
    public function getAuthors(AuthorRepository $authRepo): Response
    {

        // $authors = $authRepo->findAll();

        return $this->render('author/list.html.twig', [
            'authors' => $authRepo->findAll(),
        ]);
    }
    //with manager regitry
    #[Route('/all', name: 'author_getAll')]
    public function getAll(EntityManagerInterface $mr): Response
    {
        // $manager = $mr->getManager()->getRepository(Author::class)->findAll();;

        $authors = $mr->getRepository(Author::class)->findAll();
        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }


    //add static
    #[Route('/add', name: 'author_addAuthor')]
    public function addAuthor(EntityManagerInterface $mr): Response
    {
        // $manager = $mr->getManager()->getRepository(Author::class)->findAll();;
        $author = new Author();
        $author->setUsername("abouelkassem");
        $author->setEmail("abouelkassem@gmail.com");
        $author->setNbBook(50);
        // if ($author) {
        $mr->persist($author);
        $mr->flush();
        // return new Response('added with succes');
        // }

        return $this->redirectToRoute('author_getAuthors');
    }


    //add with form

    #[Route('/insert', name: 'author_insertAuthor')]
    public function insertAuthor(EntityManagerInterface $mr, Request $request): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $mr->persist($author);
            $mr->flush();

            return $this->redirectToRoute('author_getAuthors');
        }

        return $this->render('author/form.html.twig', [
            'authorForm' => $form,
        ]);
    }

    //add with form

    #[Route('/update/{id}', name: 'author_updateAuthor')]
    public function updateAuthor(EntityManagerInterface $mr, Request $request, $id): Response
    {
        $author = new Author();
        $author = $mr->getRepository(Author::class)->find($id);
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $mr->persist($author);
            $mr->flush();

            return $this->redirectToRoute('author_getAuthors');
        }

        return $this->render('author/form.html.twig', [
            'authorForm' => $form,
        ]);
    }

    //delete author
    #[Route('/delete/{id}', name: 'author_delete')]
    public function delete(EntityManagerInterface $mr, $id): Response
    {
        $author = $mr->getRepository(Author::class)->find($id);
        $mr->remove($author);
        $mr->flush();

        return $this->redirectToRoute('author_getAuthors');
    }
}
