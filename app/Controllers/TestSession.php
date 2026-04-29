<?php
namespace App\Controllers;

class TestSession extends BaseController
{
    public function index()
    {
        session()->set('usuario', 'Prueba');
        echo session()->get('usuario');
    }
}
