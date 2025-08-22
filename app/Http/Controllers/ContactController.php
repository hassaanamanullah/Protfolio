<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use Illuminate\Routing\Controller;


class ContactController extends Controller
{
    public function store(ContactFormRequest $request)
    {
        return $request->save();
    }
}
