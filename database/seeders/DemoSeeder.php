<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Module;
use App\Models\Product;
use App\Models\Portfolio;
use App\Models\Post;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Categorías
        $nfc = Category::create([
            'slug' => 'nfc',
            'name' => ['es' => 'Módulos NFC', 'en' => 'NFC Modules'],
            'description' => ['es' => 'Lectores y escritores NFC', 'en' => 'NFC readers and writers'],
            'icon' => '📡',
            'order' => 1,
        ]);

        $eink = Category::create([
            'slug' => 'eink',
            'name' => ['es' => 'Pantallas E-Ink', 'en' => 'E-Ink Displays'],
            'icon' => '🖥️',
            'order' => 2,
        ]);

        // Productos
        $product1 = Product::create([
            'slug'              => 'nfc-reader-esp32',
            'category_id'       => $nfc->id,
            'title'             => ['es' => 'Lector NFC ESP32', 'en' => 'NFC Reader ESP32'],
            'description'       => ['es' => 'Módulo lector NFC basado en ESP32 con soporte para tarjetas MIFARE, NTAG y FeliCa. Ideal para proyectos de control de acceso, pagos y automatización.', 'en' => 'ESP32-based NFC reader module with support for MIFARE, NTAG and FeliCa cards. Ideal for access control, payments and automation projects.'],
            'short_description' => ['es' => 'Lector NFC con ESP32, WiFi y Bluetooth integrados.', 'en' => 'NFC reader with integrated ESP32, WiFi and Bluetooth.'],
            'price'             => 24.99,
            'currency'         => 'EUR',
            'featured'          => true,
            'active'            => true,
            'sku'               => 'HX-NFC-001',
        ]);

        $product2 = Product::create([
            'slug'              => 'eink-display-module',
            'category_id'       => $eink->id,
            'title'             => ['es' => 'Módulo Pantalla E-Ink', 'en' => 'E-Ink Display Module'],
            'description'       => ['es' => 'Pantalla de tinta electrónica de 2.9" con controlador integrado. Bajo consumo, perfecta para dashboards y etiquetas de precio.', 'en' => '2.9" e-ink display with integrated controller. Low power, perfect for dashboards and price tags.'],
            'short_description' => ['es' => 'Pantalla E-Ink 2.9" de bajo consumo.', 'en' => '2.9" low power E-Ink display.'],
            'price'             => 18.50,
            'currency'         => 'EUR',
            'featured'          => true,
            'active'            => true,
            'sku'               => 'HX-EINK-001',
        ]);

        // Purchase links
        $product1->purchaseLinks()->create([
            'store'  => 'amazon',
            'url'    => 'https://amazon.es',
            'locale' => 'es',
            'active' => true,
            'order'  => 1,
        ]);

        $product1->purchaseLinks()->create([
            'store'  => 'lectronz',
            'url'    => 'https://lectronz.com',
            'locale' => null,
            'active' => true,
            'order'  => 2,
        ]);

        // Módulo Learn
        $module = Module::create([
            'slug'              => 'nfc-reader-esp32-guide',
            'product_id'        => $product1->id,
            'title'             => ['es' => 'Guía: Lector NFC ESP32', 'en' => 'Guide: NFC Reader ESP32'],
            'description'       => ['es' => 'Aprende a montar y programar tu lector NFC con ESP32 desde cero.', 'en' => 'Learn to assemble and program your NFC reader with ESP32 from scratch.'],
            'short_description' => ['es' => 'Guía completa de montaje y programación.', 'en' => 'Complete assembly and programming guide.'],
            'version'           => 'v1.0',
            'difficulty'        => 'beginner',
            'tags'              => ['ESP32', 'NFC', 'Arduino', 'I2C'],
            'featured'          => true,
            'active'            => true,
            'published_at'      => now(),
        ]);

        // Portfolio
        Portfolio::create([
            'slug'              => 'sistema-control-acceso',
            'title'             => ['es' => 'Sistema de Control de Acceso', 'en' => 'Access Control System'],
            'description'       => ['es' => 'Sistema completo de control de acceso con lectores NFC, panel de administración web y registro de eventos en tiempo real.', 'en' => 'Complete access control system with NFC readers, web admin panel and real-time event logging.'],
            'short_description' => ['es' => 'Control de acceso con NFC y panel web.', 'en' => 'NFC access control with web panel.'],
            'client'            => 'Cliente confidencial',
            'show_client'       => false,
            'services'          => ['Diseño electrónico', 'Software', 'PCB'],
            'tags'              => ['NFC', 'ESP32', 'Laravel', 'IoT'],
            'featured'          => true,
            'active'            => true,
            'order'             => 1,
        ]);

        // Blog post
        Post::create([
            'slug'         => 'introduccion-nfc-esp32',
            'title'        => ['es' => 'Introducción a NFC con ESP32', 'en' => 'Introduction to NFC with ESP32'],
            'excerpt'      => ['es' => 'En este artículo exploramos cómo usar NFC con ESP32 para crear proyectos de automatización.', 'en' => 'In this article we explore how to use NFC with ESP32 to create automation projects.'],
            'body'         => ['es' => '<p>Contenido del artículo...</p>', 'en' => '<p>Article content...</p>'],
            'category'     => 'tutorial',
            'tags'         => ['NFC', 'ESP32', 'Tutorial'],
            'featured'     => true,
            'active'       => true,
            'published_at' => now(),
        ]);
    }
}
