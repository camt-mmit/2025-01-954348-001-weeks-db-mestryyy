<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    function showHome(): view {
        return view('home');
    }

    function showFriends(): view {
        return view('friends');
    }

    function showSchedule(): view {
        return view('schedule');
    }

    function showAboutMe(): view {
        return view('about-me');
    }
}
