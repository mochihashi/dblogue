<?php

namespace App\Http\Controllers\Error;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

class ErrorController extends Controller
{
    public function __construct(Request $request)
    {
        parent::__construct($request, false);
    }

    public function expired()
    {
        return $this->getView('app.error.error-expired');
    }
}
