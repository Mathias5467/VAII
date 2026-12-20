<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthApiController extends BaseController
{
    public function index(Request $request): Response
    {
        throw new HttpException(404);
    }

    public function login(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $logged = $this->app->getAuthenticator()->login(
            (string)$request->post('username'),
            (string)$request->post('password')
        );

        if (!$logged) {
            throw new HttpException(401, 'Nesprávne prihlasovacie meno alebo heslo.');
        }

        return $this->json(['redirect' => $this->url('home.index')]);
    }
}
