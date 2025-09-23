<?php

namespace App\Http\Controllers;

class IndexController extends Controller
{
    public function index()
    {
        $response = file_get_contents('http://localhost:8080/groups');
        $groups = json_decode($response, true);

        return view('index', [
            'groups' => $groups
        ]);
    }
}
