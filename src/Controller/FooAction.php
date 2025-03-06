<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\BookRepository;

class FooAction
{
    public function __invoke(BookRepository $bookRepository)
    {
        $book = $bookRepository->find(3);

        $books = $bookRepository->findOneBy(['name' => 'An American Tragedy']);

        $books = $bookRepository->findBy(['name' => 'An American Tragedy']);
    }
}