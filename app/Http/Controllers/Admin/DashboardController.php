<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\GalleryPhoto;
use App\Models\Major;
use App\Models\News;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Registration::count();
        $byMajor = Registration::query()
            ->selectRaw('jurusan_nama, count(*) as total')
            ->groupBy('jurusan_nama')->orderByDesc('total')->get();

        return view('admin.dashboard', [
            'total' => $total,
            'wait' => Registration::where('status', 'Menunggu verifikasi')->count(),
            'process' => Registration::where('status', 'Sedang diverifikasi')->count(),
            'ok' => Registration::where('status', 'Diterima')->count(),
            'no' => Registration::where('status', 'Ditolak')->count(),
            'today' => Registration::whereDate('created_at', now()->toDateString())->count(),
            'psg' => Registration::where('jalur', 'PSG')->count(),
            'nonPsg' => Registration::where('jalur', 'Non-PSG')->count(),
            'byMajor' => $byMajor,
            'latest' => Registration::latest()->take(6)->get(),
            'unread' => ContactMessage::where('is_read', false)->count(),
            'wave' => RegistrationWave::current(),
            'ppdbOpen' => Setting::get('ppdb_open', '1') !== '0',
            'counts' => [
                'sliders' => Slider::count(), 'majors' => Major::count(), 'facilities' => Facility::count(),
                'activities' => Activity::count(), 'gallery' => GalleryPhoto::count(), 'news' => News::count(), 'staff' => Staff::count(),
            ],
            // Ingatkan admin jika masih memakai password bawaan dari seeder
            'defaultPassword' => Hash::check('admin123', Auth::user()->password),
        ]);
    }
}
