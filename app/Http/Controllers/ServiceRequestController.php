<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        $q       = $request->input('q');
        $urgency = $request->input('urgency');
        $status  = $request->input('status');
        $sort    = $request->input('sort', 'recent');

        $requests = ServiceRequest::query()
            ->when($q, fn($qr) => $qr->where(function($w) use ($q) {
                $w->where('public_id','like',"%{$q}%")
                  ->orWhere('customer_name','like',"%{$q}%")
                  ->orWhere('problem_type','like',"%{$q}%");
            }))
            ->when($urgency, fn($qr) => $qr->where('urgency', $urgency))
            ->when($status,  fn($qr) => $qr->where('status',  $status))
            ->when(
                $sort === 'recent',
                fn($qr) => $qr->latest(),
                fn($qr) => $sort === 'oldest' ? $qr->oldest() : $qr->orderBy('public_id')
            )
            ->paginate(12)
            ->withQueryString();

        return view('admin.service_request', compact('requests', 'q', 'urgency', 'status', 'sort'));
    }

    public function create()
    {
        $workers = $this->getActiveWorkers();
        return view('admin.create_service', compact('workers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'public_id'          => ['required','string','regex:/^\d{4,6}$/','unique:service_requests,public_id'],
            'customer_name'      => ['required','string','max:160'],
            'problem_type'       => ['required','string','max:120'],
            'urgency'            => ['required', Rule::in(['low','medium','high'])],
            'status'             => ['required', Rule::in(['open','assigned','in_progress','resolved','cancelled'])],
            'description'        => ['nullable','string'],
            'service_worker_id'  => ['nullable','string','regex:/^(?:[A-Fa-f0-9\-]{32,36})$/'],
            'address'            => ['nullable','string','max:255'],
            'assigned_date'      => ['nullable','date'],
            'started_time'       => ['nullable','date_format:H:i'],
            'finished_time'      => ['nullable','date_format:H:i','after_or_equal:started_time'],
            'proofs.*'           => ['nullable','image','max:5120'],
            // NEW:
            'feedback'           => ['nullable','string','max:255'],
            'remarks'            => ['nullable','string'],
        ]);

        $data['service_worker_id'] = $this->hexToBinNullable($request->input('service_worker_id'));
        if (!array_key_exists('proofs', $data)) $data['proofs'] = [];

        $serviceRequest = ServiceRequest::create($data);

        $newProofs = [];
        if ($request->hasFile('proofs')) {
            foreach ($request->file('proofs') as $file) {
                if (!$file || !$file->isValid()) continue;
                $path = $file->store("service_requests/{$serviceRequest->public_id}/proofs", 'public');
                $newProofs[] = ['file_path' => $path, 'caption' => null];
            }
        }
        if ($newProofs) {
            $serviceRequest->proofs = array_values(array_merge($serviceRequest->proofs ?? [], $newProofs));
            $serviceRequest->save();
        }

        return redirect()->route('service_requests.index')->with('success','Service request created.');
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $serviceRequest->load(['worker' => function($q) {
            $q->select('id','public_id','first_name','last_name','full_name');
        }]);

        return view('admin.view_request', ['requestItem' => $serviceRequest]);
    }

    public function edit(ServiceRequest $serviceRequest)
    {
        $workers = $this->getActiveWorkers();
        return view('admin.edit_service', ['requestItem' => $serviceRequest, 'workers' => $workers]);
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        $data = $request->validate([
            'public_id'          => ['required','string','regex:/^\d{4,6}$/', Rule::unique('service_requests','public_id')->ignore($serviceRequest->id)],
            'customer_name'      => ['required','string','max:160'],
            'problem_type'       => ['required','string','max:120'],
            'urgency'            => ['required', Rule::in(['low','medium','high'])],
            'status'             => ['required', Rule::in(['open','assigned','in_progress','resolved','cancelled'])],
            'description'        => ['nullable','string'],
            'service_worker_id'  => ['nullable','string','regex:/^(?:[A-Fa-f0-9\-]{32,36})$/'],
            'address'            => ['nullable','string','max:255'],
            'assigned_date'      => ['nullable','date'],
            'started_time'       => ['nullable','date_format:H:i'],
            'finished_time'      => ['nullable','date_format:H:i','after_or_equal:started_time'],
            'proofs.*'           => ['nullable','image','max:5120'],
            'remove_proofs'      => ['sometimes','array'],
            'remove_proofs.*'    => ['integer','min:0'],
            // NEW:
            'feedback'           => ['nullable','string','max:255'],
            'remarks'            => ['nullable','string'],
        ]);

        $data['service_worker_id'] = $this->hexToBinNullable($request->input('service_worker_id'));

        $currentProofs = is_array($serviceRequest->proofs) ? $serviceRequest->proofs : [];

        $toRemove = $request->input('remove_proofs', []);
        if (!empty($toRemove) && is_array($currentProofs)) {
            foreach ($toRemove as $idx) {
                if (!isset($currentProofs[$idx])) continue;
                $fp = $currentProofs[$idx]['file_path'] ?? null;
                if ($fp && Storage::disk('public')->exists($fp)) {
                    Storage::disk('public')->delete($fp);
                }
                unset($currentProofs[$idx]);
            }
            $currentProofs = array_values($currentProofs);
        }

        $serviceRequest->update($data);

        $added = [];
        if ($request->hasFile('proofs')) {
            foreach ($request->file('proofs') as $file) {
                if (!$file || !$file->isValid()) continue;
                $path = $file->store("service_requests/{$serviceRequest->public_id}/proofs", 'public');
                $added[] = ['file_path' => $path, 'caption' => null];
            }
        }

        if ($added || $toRemove) {
            $serviceRequest->proofs = array_values(array_merge($currentProofs, $added));
            $serviceRequest->save();
        }

        return redirect()->route('service_requests.index')->with('success','Service request updated.');
    }

    public function destroy(ServiceRequest $serviceRequest)
    {
        foreach ($serviceRequest->proofs ?? [] as $item) {
            $fp = $item['file_path'] ?? null;
            if ($fp && Storage::disk('public')->exists($fp)) {
                Storage::disk('public')->delete($fp);
            }
        }

        $serviceRequest->delete();

        return redirect()->route('service_requests.index')->with('success','Service request deleted.');
    }

    private function getActiveWorkers()
    {
        return User::query()
            ->where('role', 'service_worker')
            ->where('status', 'active')
            ->orderByRaw('COALESCE(full_name, CONCAT(COALESCE(first_name,""), " ", COALESCE(last_name,"")), public_id) ASC')
            ->get(['id','public_id','first_name','last_name','full_name']);
    }

    private function hexToBinNullable(?string $value): ?string
    {
        if (!$value) return null;
        $hex = strtolower(trim($value));
        $hex = ltrim($hex, '0x');
        $hex = str_replace('-', '', $hex);
        if (ctype_xdigit($hex) && strlen($hex) === 32) {
            return hex2bin($hex);
        }
        return null;
    }
}
