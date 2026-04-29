<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

// Si quieres usar page cache SOLO en rutas públicas, lo aplicaremos abajo por patrón.
// ¡OJO! No lo pongas en $required porque cachea TODO.
use CodeIgniter\Filters\PageCache;

class Filters extends BaseFilters
{
    /**
     * Aliases para filtros
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        // NUEVOS
        'auth'          => \App\Filters\Auth::class,
        'nocache' => \App\Filters\NoCache::class, //nuevo
    ];

    /**
     * Filtros "especiales" requeridos SIEMPRE.
     * ❗ Quitamos pagecache de aquí para que NO cachee todo el sitio.
     */
    public array $required = [
        'before' => [
            'forcehttps', // si ya tienes HTTPS; si no, puedes quitarlo en local
        ],
        'after' => [
            'performance',
            'toolbar',
        ],
    ];

    /**
     * Filtros globales (se aplican a todas las rutas)
     * Activa CSRF global si te viene bien.
     */
    public array $globals = [
        'before' => [
            // 'csrf',        // Recomendado ACTIVAR en producción
            // 'invalidchars',
            // 'honeypot',
        ],
        'after' => [
            // 'secureheaders',
            // 'honeypot',
        ],
    ];

    /**
     * Filtros por método HTTP (opcional)
     */
    public array $methods = [
        // 'post' => ['csrf'],
    ];

    /**
     * Filtros por patrones de URI.
     * - Protegemos rutas privadas con 'auth' (antes) y 'nocache' (después).
     * - Aplicamos 'pagecache' SOLO a rutas públicas como login/landing (después).
     */
    public array $filters = [
        // Rutas PRIVADAS (ajusta patrones a tus rutas reales)
        'auth' => [
            'before' => [
                'panel', 'panel/*',
                'home', 'home/*',
                'catalogo', 'catalogo/*',
                'conscriptos', 'conscriptos/*',
                // agrega aquí cualquier otra sección privada
            ],
        ],
        'nocache' => [
            'after' => [
                'panel', 'panel/*',
                'home', 'home/*',
                'catalogo', 'catalogo/*',
                'conscriptos', 'conscriptos/*',
            ],
        ],

        // Rutas PÚBLICAS con page cache (opcional)
        // OJO: NUNCA caches vistas que dependan de sesión.
        'pagecache' => [
            'after' => [
                '/',            // landing pública (si tu "/" es el login, puedes quitarlo)
                'auth',         // si tu vista de /auth NO depende de flash messages, puedes cachearla
                // 'publico', 'publico/*', // ejemplos
            ],
        ],
    ];
}
