<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ServiceWorkerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $workers = User::query()
            ->where('role', 'service_worker')
            ->where('status', 'active')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('public_id', 'like', "%{$q}%")
                      ->orWhere('full_name', 'like', "%{$q}%")
                      ->orWhere('first_name', 'like', "%{$q}%")
                      ->orWhere('last_name', 'like', "%{$q}%")
                      ->orWhere('address', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderByRaw("COALESCE(NULLIF(full_name,''), CONCAT(COALESCE(last_name,''), ', ', COALESCE(first_name,'')))")
            ->select(['public_id','full_name','first_name','last_name','address','phone','email'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.service_workers', compact('workers','q'));
    }
}
