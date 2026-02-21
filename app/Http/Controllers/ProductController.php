<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            [
                'title' => 'Hell\'s Paradise',
                'genre' => 'Action, Dark Fantasy',
                'episodes' => 13,
                'studio' => 'MAPPA',
                'rating' => 8.2,
                'description' => 'Ninja Gabimaru seeks immortality in a mysterious paradise',
                'year' => 2023
            ],
            [
                'title' => 'One Piece',
                'genre' => 'Adventure, Fantasy, Action',
                'episodes' => '1000+',
                'studio' => 'Toei Animation',
                'rating' => 9.0,
                'description' => 'Monkey D. Luffy searches for the ultimate treasure with his pirate crew',
                'year' => 1999
            ],
            [
                'title' => 'Attack on Titan',
                'genre' => 'Action, Dark Fantasy, Post-apocalyptic',
                'episodes' => 87,
                'studio' => 'MAPPA, WIT Studio',
                'rating' => 9.5,
                'description' => 'Humanity fights for survival against man-eating Titans',
                'year' => 2013
            ],
            [
                'title' => 'Black Clover',
                'genre' => 'Adventure, Fantasy, Magic',
                'episodes' => 170,
                'studio' => 'Pierrot',
                'rating' => 8.4,
                'description' => 'Asta, a boy without magic, aims to become the Wizard King',
                'year' => 2017
            ],
        ];
        
        return view('products', ['animes' => $products]);
    }
}