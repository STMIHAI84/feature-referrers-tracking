<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Referral;

class ReferralController extends Controller
{
        public function index()
    {
        $items = Referral::latest()->paginate(50);
        // statistici rapide (pe pagina curentă)
        $stats = [
            'count'        => $items->total(), // total global din paginator
            'unique_hosts' => Referral::whereNotNull('referrer_host')->distinct('referrer_host')->count('referrer_host'),
            'unique_ips'   => Referral::whereNotNull('ip')->distinct('ip')->count('ip'),
        ];

        return view('admin.referrers', compact('items','stats'));
    }

}

