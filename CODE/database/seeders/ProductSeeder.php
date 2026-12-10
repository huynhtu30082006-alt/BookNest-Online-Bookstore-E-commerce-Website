<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [category slug, name, author, guest_price, member_price, stock, image path]
        $books = [
            ['literature', 'Dế Mèn Phiêu Lưu Ký', 'Tô Hoài', 62000, 55000, 40, 'images/books/de-men-phieu-luu-ky.jpg'],
            ['literature', 'Mắt Biếc', 'Nguyễn Nhật Ánh', 98000, 88000, 35, 'images/books/mat-biec.jpg'],
            ['literature', 'Cho Tôi Xin Một Vé Đi Tuổi Thơ', 'Nguyễn Nhật Ánh', 86000, 77000, 30, 'images/books/cho-toi-xin-mot-ve-di-tuoi-tho.jpg'],
            ['literature', 'The Little Prince', 'Antoine de Saint-Exupéry', 110000, 99000, 25, 'images/books/the-little-prince.jpg'],
            ['self-development', 'Atomic Habits', 'James Clear', 189000, 169000, 50, 'images/books/atomic-habits.jpg'],
            ['self-development', 'Đắc Nhân Tâm', 'Dale Carnegie', 98000, 88000, 60, 'images/books/dac-nhan-tam.jpg'],
            ['self-development', 'Deep Work', 'Cal Newport', 175000, 158000, 18, 'images/books/deep-work.jpg'],
            ['textbooks-it', 'Clean Code', 'Robert C. Martin', 320000, 288000, 15, 'images/books/clean-code.jpg'],
            ['textbooks-it', 'Introduction to Algorithms', 'Thomas H. Cormen', 650000, 585000, 8, 'images/books/introduction-to-algorithms.jpg'],
            ['textbooks-it', 'Laravel: Up & Running', 'Matt Stauffer', 410000, 369000, 12, 'images/books/laravel-up-and-running.jpg'],
            ['foreign-languages', 'English Grammar in Use', 'Raymond Murphy', 215000, 193000, 45, 'images/books/book-02-english-grammar-in-use.jpg'],
            ['foreign-languages', 'Minna no Nihongo – Sơ cấp 1', 'Nhiều tác giả', 145000, 130000, 0, 'images/books/minna-no-nihongo-1.jpg'], // out of stock demo
        ];

        foreach ($books as [$slug, $name, $author, $guest, $member, $stock, $imagePath]) {
            Product::updateOrCreate(['name' => $name], [
                'category_id' => Category::where('slug', $slug)->value('id'),
                'author' => $author,
                'description' => "{$name} by {$author}.",
                'guest_price' => $guest,
                'member_price' => $member,
                'stock' => $stock,
                'image_url' => $imagePath,
                'status' => Product::STATUS_ACTIVE,
            ]);
        }
    }
}
