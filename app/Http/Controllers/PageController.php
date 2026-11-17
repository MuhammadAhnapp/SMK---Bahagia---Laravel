<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Facility;
use App\Models\GalleryPhoto;
use App\Models\Major;
use App\Models\News;
use App\Models\Slider;
use App\Models\Staff;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'sliders' => Slider::active()->get(),
            'features' => Activity::ofType('keunggulan')->get(),
            'majors' => Major::active()->get(),
            'photos' => GalleryPhoto::active()->take(3)->get(),
            'news' => News::published()->take(3)->get(),
        ]);
    }

    public function profile()
    {
        return view('profile', [
            'yayasan' => Staff::active()->where('group', 'Yayasan')->get(),
            'teachers' => Staff::active()->where('group', 'Guru')->get(),
            'culture' => Activity::ofType('budaya')->get(),
        ]);
    }

    public function majors()
    {
        $all = Major::active()->get();

        return view('majors', [
            'psg' => $all->where('psg_available', true),
            'nonPsg' => $all->where('psg_available', false),
        ]);
    }

    public function facilities()
    {
        return view('facilities', ['facilities' => Facility::active()->get()]);
    }

    public function activities()
    {
        return view('activities', [
            'ekskul' => Activity::ofType('ekstrakurikuler')->get(),
            'organisasi' => Activity::ofType('organisasi')->get(),
            'akademik' => Activity::ofType('akademik')->get(),
            'nonakademik' => Activity::ofType('nonakademik')->get(),
            'photos' => GalleryPhoto::active()->get(),
        ]);
    }
}
