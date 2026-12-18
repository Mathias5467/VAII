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

        try {
            $data = $request->json();
        } catch (\JsonException) {
            throw new HttpException(400, 'Neplatný JSON.');
        }

        if (!is_object($data)) {
            throw new HttpException(400, 'Neplatná požiadavka.');
        }

        $logged = $this->app->getAuthenticator()->login(
            (string)($data->username ?? ''),
            (string)($data->password ?? '')
        );

        if (!$logged) {
            throw new HttpException(401, 'Nesprávne prihlasovacie meno alebo heslo.');
        }

        return $this->json(['redirect' => $this->url('home.index')]);
    }
}