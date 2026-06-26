<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::insert([

            [
                'category_id' => 1,
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'published_year' => 2018,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'published_year' => 2005,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 3,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'published_year' => 2008,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 4,
                'title' => 'Pemrograman Laravel',
                'author' => 'Rizki Pratama',
                'published_year' => 2022,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 5,
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert Kiyosaki',
                'published_year' => 1997,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'title' => 'Deep Work',
                'author' => 'Cal Newport',
                'published_year' => 2016,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'title' => 'Bumi',
                'author' => 'Tere Liye',
                'published_year' => 2014,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 3,
                'title' => 'Belajar MySQL',
                'author' => 'Abdul Kadir',
                'published_year' => 2020,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 4,
                'title' => 'Dasar Jaringan Komputer',
                'author' => 'Budi Raharjo',
                'published_year' => 2019,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 5,
                'title' => 'The Psychology of Money',
                'author' => 'Morgan Housel',
                'published_year' => 2020,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'title' => 'The 7 Habits of Highly Effective People',
                'author' => 'Stephen R. Covey',
                'published_year' => 1989,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Mindset',
                'author' => 'Carol S. Dweck',
                'published_year' => 2006,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Grit',
                'author' => 'Angela Duckworth',
                'published_year' => 2016,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Essentialism',
                'author' => 'Greg McKeown',
                'published_year' => 2014,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Eat That Frog!',
                'author' => 'Brian Tracy',
                'published_year' => 2001,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Make Your Bed',
                'author' => 'William H. McRaven',
                'published_year' => 2017,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'The Miracle Morning',
                'author' => 'Hal Elrod',
                'published_year' => 2012,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Unlimited Power',
                'author' => 'Tony Robbins',
                'published_year' => 1986,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'The Mountain Is You',
                'author' => 'Brianna Wiest',
                'published_year' => 2020,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Ikigai',
                'author' => 'Héctor García',
                'published_year' => 2016,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'title' => 'Negeri 5 Menara',
                'author' => 'Ahmad Fuadi',
                'published_year' => 2009,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Ayat-Ayat Cinta',
                'author' => 'Habiburrahman El Shirazy',
                'published_year' => 2004,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Pulang',
                'author' => 'Tere Liye',
                'published_year' => 2015,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Rindu',
                'author' => 'Tere Liye',
                'published_year' => 2014,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Hujan',
                'author' => 'Tere Liye',
                'published_year' => 2016,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Dilan 1990',
                'author' => 'Pidi Baiq',
                'published_year' => 2014,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 3,
                'title' => 'Algoritma dan Pemrograman',
                'author' => 'Rinaldi Munir',
                'published_year' => 2018,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'title' => 'Basis Data Lanjut',
                'author' => 'Kusrini',
                'published_year' => 2020,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'title' => 'Rekayasa Perangkat Lunak',
                'author' => 'Ian Sommerville',
                'published_year' => 2016,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 4,
                'title' => 'Cloud Computing',
                'author' => 'Janner Simarmata',
                'published_year' => 2021,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}