<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Tags;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function __invoke(Tags $tag){
        return view('jobs.results', ['jobs' => $tag->jobs]);
    }

}
