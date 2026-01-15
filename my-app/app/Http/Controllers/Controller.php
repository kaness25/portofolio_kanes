<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Elina Wijaya',
            'title' => 'Graphic Designer & Illustrator',
            'year' => '2022',
            'about' => 'Hai, nama saya Elina, lulusan Desain Komunikasi Visual Universitas Multimedia Nusantara (2021), sekarang bekerja sebagai freelance Graphic Designer. Spesialisasi saya termasuk desain sosial media, desain poster, dan ilustrasi cover.',
            'skills' => ['Social Media Design', 'Branding', 'Illustration'],
            'software' => ['Adobe Photoshop', 'Adobe Illustrator', 'Adobe InDesign', 'Figma'],
            'works' => [
                ['title' => 'Mix & Sip', 'desc' => 'Poster illustration for a hotel bar', 'image' => 'mix-sip.jpg'],
                ['title' => 'Let’s Make Cocktails!', 'desc' => 'Graphic design for a popular pub in the city', 'image' => 'cocktails.jpg'],
                ['title' => 'Congrats to the Grad', 'desc' => 'Poster illustration for a bar and restaurant', 'image' => 'grad.jpg'],
            ]
        ];

        return view('portfolio', compact('data'));
    }
}
