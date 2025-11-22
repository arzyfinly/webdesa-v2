<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $pageName = 'Agenda Page';
        $smallPageName = 'Full Calender';

        return view('pages.agenda.index',compact('pageName','smallPageName'));
    }

}
