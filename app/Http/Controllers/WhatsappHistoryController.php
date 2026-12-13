<?php

namespace App\Http\Controllers;

use App\Models\WhatsappMessageLog;
use Illuminate\Http\Request;

class WhatsappHistoryController extends Controller
{
    public function index(Request $request)
    {
        $logs = WhatsappMessageLog::with([
            'student',
            'sender',
            'violation',
            'warningLetter',
        ])
            ->latest('created_at')
            ->paginate(10);

        return view('whatsapp-history.index', compact('logs'));
    }
}
