<?php

namespace App\Controller;

use App\Service\TaskService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    public function __construct(private TaskService $taskService) {}

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return new Response("The back-end logic is starting...");
    }

    #[Route('/tasks', name: 'app_tasks_list', methods: ['GET'])]
    public function tasksList(): Response
    {
        // The controller gets the array from the service, then formats it
        $tasks = $this->taskService->getAllTasks();
        return $this->render('tasks/list.html.twig', ['tasks' => $tasks]);
    }

    #[Route('/tasks', name: 'app_tasks_create', methods: ['POST'])]
    public function addTask(Request $request): RedirectResponse
    {
        // the same route but different method
        $NewTask = $request->request->get('task_title');
        $errors = $this->taskService->addTask($NewTask);
        if(count($errors)){
            $this->addFlash('error',implode(",", $errors));
            return $this->redirectToRoute('app_tasks_new');
        }
        $this->addFlash('success', "Task Created Successfully");
        return $this->redirectToRoute('app_tasks_list');
    }

    #[Route('/tasks/new', name: 'app_tasks_new', methods: ['GET'])]
    public function newTasks(): Response
    {
        return $this->render('tasks/new.html.twig', ['task' => null]);
    }

    #[Route('/tasks/{id}/delete', name: 'app_tasks_delete', methods: ['POST'])]
    public function deleteTask(int $id): RedirectResponse
    {
        $this->taskService->deleteTask($id);
        $this->addFlash('success', "Task Deleted Successfully");
        return $this->redirectToRoute('app_tasks_list');
    }

    #[Route('/tasks/{id}/update', name: 'app_tasks_get', methods: ['GET'])]
    public function getTask(int $id): Response
    {
        $task = $this->taskService->getTaskById($id);
        // checking for null
        if (!$task)
            throw $this->createNotFoundException("Task Not Found");
        return $this->render('tasks/new.html.twig', ['task' => $task]);
    }

    #[Route('/tasks/{id}/update', name: 'app_tasks_update', methods: ['POST'])]
    public function updateTask(int $id, Request $request): RedirectResponse
    {
        $task = $this->taskService->getTaskById($id);
        if (!$task) {
            throw $this->createNotFoundException('Task not found');
        }
        $title = $request->request->get('task_title');
        $errors = $this->taskService->updateTask($task, $title);
        if(count($errors)){
            $this->addFlash('error',implode(",", $errors));
            return $this->redirectToRoute('app_tasks_get', ['id' => $id ]);
        }
        $this->addFlash('success', "Task Updated Successfully");
        return $this->redirectToRoute('app_tasks_list');
    }
}
