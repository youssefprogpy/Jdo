<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use App\Repository\TaskRepository;
use App\Entity\Task;
use Exception;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Bundle\SecurityBundle\Security;

final class TaskService
{
    // dependacy injection in action with 4 concepts
    public function __construct(private EntityManagerInterface $Manager, private TaskRepository $Repo, private ValidatorInterface $Validator, private Security $Security)
    {
    }

    public function getAllTasks(): array
    {
        // asking the db to display all tasks using repo(TaskRepository the ready method)
        // filtering by user
        return $this->Repo->findBy(['owner'=> $this->Security->getUser()]);
    }

    public function addTask(string $title): array
    {
        $task = new Task();
        $task->setTitle($title);
        $task->setOwner($this->Security->getUser());
        // checking for validation errors
        $errors = $this->Validator->validate($task);
        $errorMessages = [];
        if(count($errors)> 0){
            // errors empty we save else we throw an exception
            foreach($errors as $error){
                $errorMessages[] = $error->getMessage();
            }
            return $errorMessages;
        }
        $this->Manager->persist($task);
        $this->Manager->flush();
        return [];
    }
    public function deleteTask(int $id): void
    {
        // repo reads, manager writes
        $task = $this->Repo->find($id);
        if ($task) {
            $this->Manager->remove($task);
            $this->Manager->flush();
        }
    }
    public function getTaskById(int $id): ?Task
    {
        // ? means it might return Task object or null
        return $this->Repo->find($id);
    }
    public function updateTask(Task $task, string $title): array
    {
        $task->setTitle($title);
        $errors = $this->Validator->validate($task);
        $errorMessages = [];
        if(count($errors)> 0){
            // errors empty we save else we throw an exception
            foreach($errors as $error){
                $errorMessages[] = $error->getMessage();
            }
            return $errorMessages;
        }
        $this->Manager->flush();
        return [];
    }
}
