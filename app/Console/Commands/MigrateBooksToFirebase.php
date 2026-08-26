<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Services\FirebaseBookService;
use Illuminate\Console\Command;

class MigrateBooksToFirebase extends Command
{
    protected $signature = 'firebase:migrate-books {--delete-local : Delete local books after a successful migration}';

    protected $description = 'Copy existing local books into the Firebase books collection';

    public function handle(FirebaseBookService $books): int
    {
        $localBooks = Book::all();

        foreach ($localBooks as $book) {
            $books->create($book->only([
                'title', 'author', 'description', 'price', 'cover_image', 'category',
            ]));
        }

        if ($this->option('delete-local')) {
            Book::query()->delete();
        }

        $this->info("Migrated {$localBooks->count()} book(s) to Firebase.");

        return self::SUCCESS;
    }
}