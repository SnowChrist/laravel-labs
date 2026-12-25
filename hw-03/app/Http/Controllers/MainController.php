<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $path = public_path('articles.json');

        if (!is_file($path) || !is_readable($path)){
            abort(500, "Файл с новостями недоступен");
        }

        $json = file_get_contents($path);

        if ($json === false) {
            abort(500, "Не удалось прочитать файл с новостями");
        }

        try{
            $articles = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch(\JsonException $e){
            abort(500, "Некорректный JSON");
        }
        if (!is_array($articles) || !array_is_list($articles)){
            abort(500, "Неверный формат списка новостей");
        }

        return view('home', ['articles' => $articles]);
    }

    public function galery(int $id)
    {
        $path = public_path('articles.json');

        if (!is_file($path) || !is_readable($path)){
            abort(500, "Файл с новостями недоступен");
        }

        $json = file_get_contents($path);

        if ($json === false){
            abort(500, "Неудалось прочитать файл с новостями");
        }

        try{
            $articles = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch(\JsonException $e){
            abort(500, "Некорректный JSON");
        }
        if (!is_array($articles) || !array_is_list($articles)){
            abort(500, "Неверный формат списка новостей");
        }

        if (!isset($articles[$id]) || !is_array($articles[$id])){
            abort(404, "Новость не найдена");
        }

        $article = $articles[$id];

        if (
            !isset($article['name'], $article['full_image']) ||
            !is_string($article['name']) ||
            !is_string($article['full_image']) ||
            !in_array($article['full_image'], ['full.jpeg', 'full_2.jpeg'], true)
        ){
            abort(500, "Некорректные данные изображения");
        }

        return view('galery', ['article' => $article]);
    }
}
