<?php

namespace App\Http\Controllers;

use App\Models\ContactInfo;
use App\Models\FooterSection;
use App\Models\NavbarItem;
use App\Models\PortfolioItem;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class DocsController extends Controller
{
    protected function sharedData(): array
    {
        return [
            'settings' => SiteSetting::all()->pluck('value', 'key'),
            'navbarItems' => NavbarItem::active()->topLevel()->orderBy('order')->with('children')->get(),
            'socialLinks' => SocialLink::active()->orderBy('order')->get(),
            'footerSections' => FooterSection::active()->orderBy('order')->get(),
            'contactInfo' => ContactInfo::all()->pluck('value', 'key'),
            'portfolioItems' => PortfolioItem::active()->orderBy('order')->get(),
        ];
    }

    protected function sections(): array
    {
        return [
            [
                'title' => 'Mulai',
                'icon' => 'fas fa-rocket',
                'pages' => [
                    ['slug' => 'pengenalan', 'title' => 'Tentang NusaMedika', 'view' => 'pengenalan'],
                    ['slug' => 'fitur', 'title' => 'Fitur Utama', 'view' => 'fitur'],
                    ['slug' => 'arsitektur', 'title' => 'Arsitektur & Teknologi', 'view' => 'arsitektur'],
                ],
            ],
            [
                'title' => 'Instalasi',
                'icon' => 'fas fa-server',
                'pages' => [
                    ['slug' => 'kebutuhan-sistem', 'title' => 'Kebutuhan Sistem', 'view' => 'kebutuhan-sistem'],
                    ['slug' => 'instalasi', 'title' => 'Instalasi', 'view' => 'instalasi'],
                    ['slug' => 'konfigurasi-awal', 'title' => 'Konfigurasi Awal', 'view' => 'konfigurasi-awal'],
                ],
            ],
            [
                'title' => 'Panduan Penggunaan',
                'icon' => 'fas fa-user-doctor',
                'pages' => [
                    ['slug' => 'pendaftaran-pasien', 'title' => 'Registrasi Pasien (RJ / RI / IGD)', 'view' => 'pendaftaran-pasien'],
                    ['slug' => 'rekam-medis', 'title' => 'EMR Dinamis & Pemeriksaan', 'view' => 'rekam-medis'],
                    ['slug' => 'master-data', 'title' => 'Master Data', 'view' => 'master-data'],
                    ['slug' => 'modul-akses', 'title' => 'Modul, Hak Akses & Sidebar', 'view' => 'modul-akses'],
                ],
            ],
            [
                'title' => 'Integrasi',
                'icon' => 'fas fa-plug',
                'pages' => [
                    ['slug' => 'api', 'title' => 'API & Komponen Frontend', 'view' => 'api'],
                    ['slug' => 'integrasi-bpjs', 'title' => 'Integrasi BPJS & SEP', 'view' => 'integrasi-bpjs'],
                    ['slug' => 'integrasi-server', 'title' => 'Integrasi Server & PostgreSQL', 'view' => 'integrasi-server'],
                ],
            ],
            [
                'title' => 'Open Source',
                'icon' => 'fas fa-code-branch',
                'pages' => [
                    ['slug' => 'kontribusi', 'title' => 'Panduan Kontribusi', 'view' => 'kontribusi'],
                    ['slug' => 'lisensi', 'title' => 'Lisensi', 'view' => 'lisensi'],
                ],
            ],
        ];
    }

    public function index()
    {
        return view('docs.index', array_merge($this->sharedData(), [
            'sections' => $this->sections(),
        ]));
    }

    public function show(string $page)
    {
        $activePage = null;
        foreach ($this->sections() as $section) {
            foreach ($section['pages'] as $docPage) {
                if ($docPage['slug'] === $page) {
                    $activePage = $docPage + ['section' => $section['title']];
                    break 2;
                }
            }
        }

        abort_if($activePage === null, 404);

        if (!view()->exists("docs.pages.{$activePage['view']}")) {
            abort(404);
        }

        $content = view("docs.pages.{$activePage['view']}")->render();

        return view('docs.page', array_merge($this->sharedData(), [
            'sections' => $this->sections(),
            'activePage' => $activePage,
            'content' => $content,
        ]));
    }
}
