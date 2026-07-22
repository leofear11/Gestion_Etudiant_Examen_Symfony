<?php

// Espace de nom
namespace App\Controller;


use App\Entity\Student;
use App\Repository\StudentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
// Gérer la navigation & Gérer la routage
// use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\StudentType;

final class StudentController extends AbstractController
{
    // Définir un attribut root
    // http://127.0.0.1:8000/student
    #[Route('/student', name: 'app_student')]
    public function index(StudentRepository $repository, Request $request): Response
    {
        $student = $repository->findAll();

        // Methode de la classe AbstractController
        return $this->render('student/index.html.twig', [
            'controller_name' => 'StudentController',
            'students' => $student
        ]);
    }

    // Page pour la formulaire d'ajout d'un étudiant
    #[Route('/student/add', name: 'app_student_add')]
    public function add(Request $request, StudentRepository $repository): Response
    {
        // Créer un nouvel étudiant
        $student = new Student();

        // Créer le formulaire à partir de la classe StudentType
        $form = $this->createForm(StudentType::class, $student);

        // Gérer la soumission du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Enregistrer l'étudiant dans la base de données
            $repository->save($student, true);

            // Rediriger vers la liste des étudiants après l'ajout
            return $this->redirectToRoute('app_student');
        }

        // Afficher le formulaire d'ajout d'un étudiant
        return $this->render('student/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }   
}
