<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Portofolio; 

class PageController extends Controller
{
    function index() {

        $hero = [
            'title' => "Selamat datang di website kami",
            'subtitle' => "Halaman ini adalah halaman utama Website Perusahaan"
        ];

        $about = [
            'intro' => "ami adalah tim pengembang website yang berfokus pada pembuatan Web Company Profile yang profesional, modern, dan responsif. 
            Kami membantu perusahaan, UMKM, maupun personal brand dalam membangun identitas digital yang kuat dan terpercaya. Dengan menggabungkan desain yang menarik, 
            struktur yang rapi, serta teknologi web terkini seperti HTML, CSS, dan JavaScript, kami memastikan setiap website tidak hanya tampil menarik tetapi juga mudah digunakan dan optimal di berbagai perangkat.

            Kami percaya bahwa website bukan sekadar tampilan online, tetapi merupakan representasi dari visi, nilai, dan kualitas sebuah perusahaan. 
            Oleh karena itu, kami selalu mengutamakan detail, kecepatan akses, dan pengalaman pengguna dalam setiap proyek yang kami kerjakan.

        Komitmen kami adalah memberikan solusi digital yang efektif, tepat waktu, dan sesuai dengan kebutuhan klien, sehingga dapat membantu meningkatkan kredibilitas serta memperluas jangkauan bisnis di era digital.",
            'visi' => [
                "Menjadi profesional yang terus berkembang.",
                "Menjadi pribadi yang unggul dan berkomitmen terhadap kualitas."
            ],
            'value' => [
                "Integritas",
                "Profesionalisme",
                "Komitmen terhadap Kualitas",
                "Kemauan untuk Terus Belajar",
                "Kerja Sama dan Komunikasi"
            ]
        ];

        $services = Service::allDummy();
        $portofolio = Portofolio::allDummy();

        return view('index', compact('hero', 'about', 'services', 'portofolio'));
        
    }

   function project_show($slug) {
    $project = Portofolio::findBySlug($slug);

    abort_if(!$project, 404);

    return view('project_show', compact('project'));
}

    function login() {
        return view('login');
    }

    function data() {
        return view('data');
    }
}