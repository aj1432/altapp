<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $projects = [
            [
                'title' => 'AltApp SaaS Dashboard',
                'summary' => 'A responsive analytics dashboard with role-based access and real-time KPIs.',
                'stack' => ['Laravel', 'Livewire', 'Tailwind CSS'],
                'link' => 'https://example.com/dashboard',
            ],
            [
                'title' => 'Studio Landing Page',
                'summary' => 'A fast, SEO-friendly landing experience for a creative studio.',
                'stack' => ['Laravel', 'Alpine.js', 'Vite'],
                'link' => 'https://example.com/studio',
            ],
            [
                'title' => 'Mobile Commerce API',
                'summary' => 'RESTful API powering a mobile shopping app with secure payments.',
                'stack' => ['Laravel', 'Sanctum', 'PostgreSQL'],
                'link' => 'https://example.com/api',
            ],
        ];

        $skills = [
            'Product Design',
            'Full-stack Laravel Development',
            'API Architecture',
            'Performance Optimization',
            'Team Leadership',
        ];

        return view('portfolio.index', [
            'projects' => $projects,
            'skills' => $skills,
        ]);
    }
}
