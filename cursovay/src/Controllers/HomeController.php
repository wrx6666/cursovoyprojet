<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

final class HomeController extends Controller
{
    public function index(): void
    {
        $categories = [
            'performance' => [
                'label' => 'Производительность',
                'tagline' => 'Оптимальные настройки FPS и загрузки — без лишней нагрузки на систему',
                'image' => '/img/hero-performance.png',
            ],
            'combat' => [
                'label' => 'Комбат',
                'tagline' => 'Оптимальные настройки, бинды, твики и 10+ инструментов — в одном приложении',
                'image' => '/img/hero-combat.png',
            ],
            'balance' => [
                'label' => 'Баланс',
                'tagline' => 'Сбалансированные пресеты для комфортной игры без перегруза интерфейса',
                'image' => '/img/hero-balance.png',
            ],
            'graphics' => [
                'label' => 'Графика',
                'tagline' => 'Твики графики и постобработки под ваше железо и монитор',
                'image' => '/img/hero-graphics.png',
            ],
        ];

        $activeCategory = $_GET['cat'] ?? 'combat';
        if (!isset($categories[$activeCategory])) {
            $activeCategory = 'combat';
        }

        View::render('home/index', [
            'title' => $this->appConfig()['default_title'],
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'activeData' => $categories[$activeCategory],
            'serverTime' => date('d.m.Y H:i'),
        ]);
    }

    public function hello(string $name): void
    {
        View::render('home/hello', [
            'title' => 'Страница приветствия',
            'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        ]);
    }

    public function bye(string $name): void
    {
        View::render('home/bye', [
            'title' => 'До встречи',
            'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        ]);
    }
}
