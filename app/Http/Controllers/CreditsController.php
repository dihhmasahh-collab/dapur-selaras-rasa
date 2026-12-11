<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CreditsController extends Controller
{
    /**
     * Foto produk yang dipakai sebagai contoh, bersumber dari Wikimedia Commons.
     *
     * @return array<int, array{product:string, title:string, author:string, license:string, url:string}>
     */
    public static function images(): array
    {
        return [
            [
                'product' => 'Lamaran Sederhana',
                'title' => 'Engagement gifts basket (01).jpg',
                'author' => 'Moheen Reeyad',
                'license' => 'CC BY-SA 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Engagement_gifts_basket_(01).jpg',
            ],
            [
                'product' => 'Seserahan Elegan',
                'title' => 'Kue Tampah.jpg',
                'author' => 'Fhikri Latifi',
                'license' => 'CC BY 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Kue_Tampah.jpg',
            ],
            [
                'product' => 'Tumpeng Mini (10 Porsi)',
                'title' => 'Tumpeng tradisional.jpg',
                'author' => 'Mrajak Semi',
                'license' => 'CC BY-SA 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Tumpeng_tradisional.jpg',
            ],
            [
                'product' => 'Tumpeng Sedang (15 Porsi)',
                'title' => 'Tumpeng Perayaan.jpg',
                'author' => 'Fwairydaze',
                'license' => 'CC BY 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Tumpeng_Perayaan.jpg',
            ],
            [
                'product' => 'Risoles Mayo',
                'title' => 'Risoles dengan Isi.jpg',
                'author' => 'RT. Hakimi',
                'license' => 'CC BY-SA 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Risoles_dengan_Isi.jpg',
            ],
            [
                'product' => 'Lemper Ayam',
                'title' => 'Kue lemper kukus.jpg',
                'author' => 'Nafisathallah',
                'license' => 'CC BY 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Kue_lemper_kukus.jpg',
            ],
            [
                'product' => 'Snack Box Standard',
                'title' => 'Macam-macam kue basah.jpg',
                'author' => 'Cendy00',
                'license' => 'CC BY 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Macam-macam_kue_basah.jpg',
            ],
            [
                'product' => 'Snack Box Premium',
                'title' => 'Kue kering Idul Fitri.JPG',
                'author' => 'Midori',
                'license' => 'CC BY 3.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Kue_kering_Idul_Fitri.JPG',
            ],
            [
                'product' => 'Nasi Box Ayam Goreng',
                'title' => 'Nasi Kotak-1.jpg',
                'author' => 'Indonesiagood',
                'license' => 'CC BY 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Nasi_Kotak-1.jpg',
            ],
            [
                'product' => 'Nasi Box Ayam Bakar',
                'title' => 'Set menu Ayam Bakar Tempe Tahu.jpg',
                'author' => 'christian r from Jakarta',
                'license' => 'CC BY-SA 2.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Set_menu_Ayam_Bakar_Tempe_Tahu.jpg',
            ],
            [
                'product' => 'Parsel Snack Keluarga',
                'title' => 'A basket of fruits.jpg',
                'author' => 'Suyash Dwivedi',
                'license' => 'CC BY-SA 4.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:A_basket_of_fruits.jpg',
            ],
            [
                'product' => 'Parsel Premium',
                'title' => 'Exotic Fruit Gift Basket (4461109309).jpg',
                'author' => 'Vegan Feast Catering',
                'license' => 'CC BY 2.0',
                'url' => 'https://commons.wikimedia.org/wiki/File:Exotic_Fruit_Gift_Basket_(4461109309).jpg',
            ],
        ];
    }

    public function index(): View
    {
        return view('public.credits', [
            'images' => self::images(),
        ]);
    }
}
