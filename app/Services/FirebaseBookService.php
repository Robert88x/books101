<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Pagination\LengthAwarePaginator;

class FirebaseBookService
{
    public function all(): array
    {
        return $this->documents();
    }

    public function findOrFail(string|int $id): Book
    {
        $snapshot = $this->collection()->document((string) $id)->snapshot();

        abort_unless($snapshot->exists(), 404);

        return $this->model((string) $id, $snapshot->data());
    }

    public function findMany(array $ids): array
    {
        $wanted = array_map('strval', $ids);

        return array_values(array_filter(
            $this->all(),
            fn (Book $book) => in_array((string) $book->id, $wanted, true)
        ));
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        $books = collect($this->all());
        $page = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $books->forPage($page, $perPage)->values(),
            $books->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
    }

    public function create(array $attributes): Book
    {
        $now = now()->toIso8601String();
        $data = array_merge($attributes, ['created_at' => $now, 'updated_at' => $now]);
        $reference = $this->collection()->add($data);

        return $this->model($reference->id(), $data);
    }

    public function update(string|int $id, array $attributes): Book
    {
        $book = $this->findOrFail($id);
        $data = array_merge($book->getAttributes(), $attributes, ['updated_at' => now()->toIso8601String()]);
        unset($data['id']);
        $this->collection()->document((string) $id)->set($data);

        return $this->model((string) $id, $data);
    }

    public function delete(string|int $id): void
    {
        $this->collection()->document((string) $id)->delete();
    }

    private function documents(): array
    {
        $books = [];

        foreach ($this->collection()->orderBy('created_at', 'DESC')->documents() as $snapshot) {
            if ($snapshot->exists()) {
                $books[] = $this->model($snapshot->id(), $snapshot->data());
            }
        }

        return $books;
    }

    private function collection()
    {
        return app(FirebaseService::class)->firestore()->database()->collection('books');
    }

    private function model(string $id, array $data): Book
    {
        $book = new Book;
        $book->setRawAttributes(array_merge($data, ['id' => $id]), true);
        $book->exists = true;

        return $book;
    }
}