<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

use Illuminate\Http\Request;

class TransportesController extends Controller
{
    public function upstream()
    {
        return Inertia::render('Transporte/Upstream');
    }
    
    public function upstream_create()
    {
        return Inertia::render('Transporte/UpstreamCreate');
    }

    public function downstream()
    {
        return Inertia::render('Transporte/Downstream');
    }

    public function downstream_create()
    {
        return Inertia::render('Transporte/DownstreamCreate');
    }
}
