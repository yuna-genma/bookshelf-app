<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $bookIds = Book::pluck('id');

        if ($users->isEmpty() || $bookIds->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            $favoriteCount = min(rand(3, 5), $bookIds->count());

            $selectedBookIds = $bookIds->random($favoriteCount);

            $user->favoriteBooks()->syncWithoutDetaching($selectedBookIds);
        }
    }
}
