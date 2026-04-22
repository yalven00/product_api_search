<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
   
    public function run(): void
    {
      
        $categoriesData = [
            [
                'name' => 'Электроника',
                'description' => 'Современные гаджеты, смартфоны, ноутбуки, планшеты и аксессуары. Высокое качество и передовые технологии.'
            ],
            [
                'name' => 'Одежда',
                'description' => 'Модная одежда для мужчин, женщин и детей. От повседневной до вечерней. Только качественные материалы.'
            ],
            [
                'name' => 'Книги',
                'description' => 'Художественная литература, учебники, научно-популярные издания. Более 10 000 наименований.'
            ],
            [
                'name' => 'Дом и сад',
                'description' => 'Товары для дома, сада и дачи. Мебель, декор, инструменты и растения для уюта в вашем доме.'
            ],
            [
                'name' => 'Спорт и отдых',
                'description' => 'Спортивный инвентарь, экипировка, велосипеды, туристическое снаряжение для активного образа жизни.'
            ],
            [
                'name' => 'Игрушки',
                'description' => 'Развивающие игрушки, конструкторы, куклы, настольные игры для детей всех возрастов.'
            ],
            [
                'name' => 'Автотовары',
                'description' => 'Автозапчасти, аксессуары, масла, автохимия и инструменты для обслуживания автомобилей.'
            ],
            [
                'name' => 'Красота и здоровье',
                'description' => 'Косметика, парфюмерия, средства гигиены, витамины и БАДы для красоты и здоровья.'
            ],
            [
                'name' => 'Продукты питания',
                'description' => 'Натуральные продукты, деликатесы, напитки, сладости и товары для здорового питания.'
            ],
            [
                'name' => 'Мебель',
                'description' => 'Корпусная и мягкая мебель, предметы интерьера. Дизайн, комфорт и функциональность.'
            ]
        ];

        foreach ($categoriesData as $categoryData) {
            Category::create($categoryData);
        }

 
        $allCategories = Category::all();

    
        $faker = Faker::create('ru_RU');

        for ($i = 0; $i < 200; $i++) {
            $category = $allCategories->random();
            
        
            $productName = $this->generateProductName($category->name, $faker);
            
            Product::create([
                'name' => $productName,
                'price' => $faker->randomFloat(2, 100, 100000), // от 100 до 100 000 руб.
                'category_id' => $category->id,
                'in_stock' => $faker->boolean(80), // 80% товаров в наличии
                'rating' => $faker->randomFloat(1, 0, 5), // рейтинг от 0 до 5
                'created_at' => $faker->dateTimeBetween('-2 years', 'now'),
                'updated_at' => now(),
            ]);
        }

     
        $this->addSpecialProducts($allCategories);
    }

  
    private function generateProductName(string $category, $faker): string
    {
        $electronics = [
            'Смартфон', 'Ноутбук', 'Планшет', 'Наушники', 'Телевизор', 
            'Умные часы', 'Фотоаппарат', 'Колонка', 'Роутер', 'Зарядное устройство'
        ];
        
        $clothing = [
            'Футболка', 'Джинсы', 'Куртка', 'Платье', 'Кроссовки', 
            'Свитер', 'Шапка', 'Шарф', 'Пальто', 'Рубашка'
        ];
        
        $books = [
            'Роман', 'Детектив', 'Фантастика', 'Учебник', 'Энциклопедия', 
            'Поэзия', 'Биография', 'Сказки', 'Комикс', 'Справочник'
        ];
        
        $home = [
            'Диван', 'Стол', 'Стул', 'Шкаф', 'Кровать', 
            'Лампа', 'Ковёр', 'Шторы', 'Полка', 'Зеркало'
        ];
        
        $sport = [
            'Мяч', 'Велосипед', 'Гантели', 'Коврик', 'Лыжи', 
            'Сноуборд', 'Ракетка', 'Палатка', 'Рюкзак', 'Бутылка'
        ];
        
        $toys = [
            'Конструктор', 'Кукла', 'Машинка', 'Мягкая игрушка', 'Пазл', 
            'Настольная игра', 'Робот', 'Железная дорога', 'Детский планшет'
        ];
        
        $auto = [
            'Моторное масло', 'Фильтр', 'Колодки', 'Аккумулятор', 'Фара',
            'Щётки стеклоочистителя', 'Антифриз', 'Автомагнитола', 'Чехлы'
        ];
        
        $beauty = [
            'Шампунь', 'Крем', 'Духи', 'Маска для лица', 'Гель для душа',
            'Помада', 'Тушь', 'Лак для ногтей', 'Сыворотка', 'Скраб'
        ];
        
        $food = [
            'Кофе', 'Чай', 'Шоколад', 'Сок', 'Мёд', 'Орехи', 'Сухофрукты',
            'Соус', 'Сыр', 'Колбаса', 'Хлеб', 'Печенье', 'Мороженое'
        ];
        
        $furniture = [
            'Шкаф', 'Кровать', 'Стол', 'Стул', 'Кресло', 'Диван', 'Комод',
            'Тумба', 'Стеллаж', 'Кухонный гарнитур', 'Матрас'
        ];
        
        $products = match($category) {
            'Электроника' => $electronics,
            'Одежда' => $clothing,
            'Книги' => $books,
            'Дом и сад' => $home,
            'Спорт и отдых' => $sport,
            'Игрушки' => $toys,
            'Автотовары' => $auto,
            'Красота и здоровье' => $beauty,
            'Продукты питания' => $food,
            'Мебель' => $furniture,
            default => ['Товар', 'Изделие', 'Продукт', 'Аксессуар', 'Комплект']
        };
        
        $productType = $faker->randomElement($products);
        $model = $faker->optional(0.7)->randomElement(['Pro', 'Max', 'Lite', 'Plus', 'Ultra', 'Premium', '']);
        $brand = $faker->optional(0.5)->randomElement([
            'Samsung', 'Apple', 'Xiaomi', 'Nike', 'Adidas', 'Sony', 'LG', 'Bosch',
            'Philips', 'Panasonic', 'Canon', 'Nikon', 'Asus', 'HP', 'Dell', 'Lenovo'
        ]);
        
        $name = $brand ? "$brand $productType" : $productType;
        if ($model) {
            $name .= " $model";
        }
        $name .= " {$faker->numberBetween(1, 99)}";
        
        return $name;
    }

 
    private function addSpecialProducts($categories): void
    {
        
        $electronicsCategory = $categories->where('name', 'Электроника')->first();
        if ($electronicsCategory) {
            Product::create([
                'name' => 'iPhone 15 Pro Max',
                'price' => 129990.00,
                'category_id' => $electronicsCategory->id,
                'in_stock' => true,
                'rating' => 4.9,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'iPhone 15 Pro',
                'price' => 109990.00,
                'category_id' => $electronicsCategory->id,
                'in_stock' => true,
                'rating' => 4.8,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'iPhone 14 Plus',
                'price' => 89990.00,
                'category_id' => $electronicsCategory->id,
                'in_stock' => true,
                'rating' => 4.7,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'iPhone 14',
                'price' => 79990.00,
                'category_id' => $electronicsCategory->id,
                'in_stock' => true,
                'rating' => 4.6,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'iPhone 13',
                'price' => 59990.00,
                'category_id' => $electronicsCategory->id,
                'in_stock' => false,
                'rating' => 4.5,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
      
        $sportCategory = $categories->where('name', 'Спорт и отдых')->first();
        if ($sportCategory) {
            Product::create([
                'name' => 'Профессиональный велосипед Trek',
                'price' => 85000.00,
                'category_id' => $sportCategory->id,
                'in_stock' => true,
                'rating' => 4.9,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'Горный велосипед Author',
                'price' => 45000.00,
                'category_id' => $sportCategory->id,
                'in_stock' => true,
                'rating' => 4.7,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'Бюджетный велосипед Stels',
                'price' => 18500.00,
                'category_id' => $sportCategory->id,
                'in_stock' => true,
                'rating' => 4.3,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'Детский велосипед',
                'price' => 12500.00,
                'category_id' => $sportCategory->id,
                'in_stock' => true,
                'rating' => 4.6,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
 
        $booksCategory = $categories->where('name', 'Книги')->first();
        if ($booksCategory) {
            Product::create([
                'name' => 'Война и мир (комплект из 2 книг)',
                'price' => 1200.00,
                'category_id' => $booksCategory->id,
                'in_stock' => true,
                'rating' => 4.8,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'Преступление и наказание',
                'price' => 450.00,
                'category_id' => $booksCategory->id,
                'in_stock' => true,
                'rating' => 4.7,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Product::create([
                'name' => 'Скучная книга для сна',
                'price' => 199.00,
                'category_id' => $booksCategory->id,
                'in_stock' => true,
                'rating' => 1.5,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
   
        $homeCategory = $categories->where('name', 'Дом и сад')->first();
        if ($homeCategory) {
            Product::create([
                'name' => 'Умная колонка Яндекс Станция',
                'price' => 15990.00,
                'category_id' => $homeCategory->id,
                'in_stock' => true,
                'rating' => 4.7,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        

        $autoCategory = $categories->where('name', 'Автотовары')->first();
        if ($autoCategory) {
            Product::create([
                'name' => 'Бракованные дворники',
                'price' => 99.00,
                'category_id' => $autoCategory->id,
                'in_stock' => true,
                'rating' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}