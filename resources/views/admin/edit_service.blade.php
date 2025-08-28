<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1"/>
  <title>Edit Service Request — {{ $requestItem->public_id }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style> body{font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,sans-serif} </style>
</head>
<body class="bg-gray-50 overflow-hidden">

<div class="w-screen h-screen grid grid-rows-[auto,1fr,auto]">
 @include('admin.topbar')
 <div class="grid grid-cols-[18rem,1fr] min-h-0">
  @include('admin.sidebar', ['active' => 'service_requests'])


    <main class="overflow-auto bg-white">
      <div class="mx-auto max-w-[980px] px-6 md:px-10 py-8 md:py-10">
        <h1 class="text-[#0B2B5B] font-extrabold text-[34px] md:text-[42px] leading-tight mb-6">
          Edit Service Request — {{ $requestItem->public_id }}
        </h1>
        <a href="{{ route('service_requests.index') }}" class="rounded-full border border-[#1B4A8A] bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20">Back to list</a>
        @if (session('success'))
          <div class="mb-6 rounded-xl border border-green-300 bg-green-50 p-3 text-green-800">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
          <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-red-800">
            <ul class="list-disc ml-5">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
          </div>
        @endif

        <form method="POST"
              action="{{ route('service_requests.update', ['serviceRequest' => $requestItem]) }}"
              enctype="multipart/form-data"
              class="grid gap-6 bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
          @csrf
          @method('PUT')

          <div class="grid gap-4 md:grid-cols-3">
            <label class="block md:col-span-1">
              <span class="block text-sm font-semibold mb-1">Public ID (4–6 digits)</span>
              <input name="public_id" value="{{ old('public_id', $requestItem->public_id) }}" required class="w-full h-11 rounded-xl border px-3" />
            </label>
            <label class="block md:col-span-2">
              <span class="block text-sm font-semibold mb-1">Customer Name</span>
              <input name="customer_name" value="{{ old('customer_name', $requestItem->customer_name) }}" required class="w-full h-11 rounded-xl border px-3" />
            </label>
          </div>

          <label class="block">
            <span class="block text-sm font-semibold mb-1">Type of Problem</span>
            <input name="problem_type" value="{{ old('problem_type', $requestItem->problem_type) }}" required class="w-full h-11 rounded-xl border px-3" />
          </label>

          <label class="block">
            <span class="block text-sm font-semibold mb-1">Address</span>
            <input name="address" value="{{ old('address', $requestItem->address) }}" class="w-full h-11 rounded-xl border px-3" placeholder="e.g., Zone 3, Barangay A"/>
          </label>

          <div class="grid gap-4 md:grid-cols-3">
            <label class="block">
              <span class="block text-sm font-semibold mb-1">Service Worker</span>
              <select name="service_worker_id" class="w-full h-11 rounded-xl border px-3">
                <option value="">— Unassigned —</option>
                @foreach ($workers as $w)
                  @php
                    $hexId = bin2hex($w->id);
                    $label = $w->full_name ?? trim(($w->first_name ?? '').' '.($w->last_name ?? '')) ?: ($w->public_id ?? 'Worker');
                  @endphp
                  <option value="{{ $hexId }}" @selected(old('service_worker_id', $requestItem->service_worker_hex)===$hexId)>{{ $label }}</option>
                @endforeach
              </select>
              <small class="text-gray-500">Controller converts HEX → binary(16).</small>
            </label>

            <label class="block">
              <span class="block text-sm font-semibold mb-1">Urgency</span>
              <select name="urgency" class="w-full h-11 rounded-xl border px-3" required>
                @foreach (['low'=>'Low','medium'=>'Medium','high'=>'High'] as $k=>$v)
                  <option value="{{ $k }}" @selected(old('urgency', $requestItem->urgency)===$k)>{{ $v }}</option>
                @endforeach
              </select>
            </label>

            <label class="block">
              <span class="block text-sm font-semibold mb-1">Status</span>
              <select name="status" class="w-full h-11 rounded-xl border px-3" required>
                @foreach (['open'=>'Open','assigned'=>'Assigned','in_progress'=>'In Progress','resolved'=>'Resolved','cancelled'=>'Cancelled'] as $k=>$v)
                  <option value="{{ $k }}" @selected(old('status', $requestItem->status)===$k)>{{ $v }}</option>
                @endforeach
              </select>
            </label>
          </div>

          <div class="grid gap-4 md:grid-cols-3">
            <label class="block">
              <span class="block text-sm font-semibold mb-1">Assigned Date</span>
              <input type="date" name="assigned_date" value="{{ old('assigned_date', $requestItem->assigned_date_formatted) }}" class="w-full h-11 rounded-xl border px-3" />
            </label>
            <label class="block">
              <span class="block text-sm font-semibold mb-1">Started Time</span>
              <input type="time" name="started_time" value="{{ old('started_time', $requestItem->started_time_formatted) }}" class="w-full h-11 rounded-xl border px-3" />
            </label>
            <label class="block">
              <span class="block text-sm font-semibold mb-1">Finished Time</span>
              <input type="time" name="finished_time" value="{{ old('finished_time', $requestItem->finished_time_formatted) }}" class="w-full h-11 rounded-xl border px-3" />
            </label>
          </div>

          <label class="block">
            <span class="block text-sm font-semibold mb-1">Description (optional)</span>
            <textarea name="description" rows="5" class="w-full rounded-xl border px-3 py-2">{{ old('description', $requestItem->description) }}</textarea>
          </label>

          <div>
            <div class="flex items-center justify-between">
              <span class="block text-sm font-semibold mb-1">Proof of Service (images)</span>
              <small class="text-gray-500">You can select multiple files</small>
            </div>
            <input type="file" name="proofs[]" accept="image/*" multiple class="block w-full rounded-xl border px-3 py-2"/>

            @php $proofs = is_array($requestItem->proofs) ? $requestItem->proofs : []; @endphp
            @if(count($proofs))
              <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($proofs as $i => $pf)
                  <figure class="border rounded-xl overflow-hidden">
                    <img src="{{ asset('storage/'.$pf['file_path']) }}" alt="{{ $pf['caption'] ?? '' }}" class="w-full h-32 object-cover">
                    <figcaption class="p-2 text-xs text-gray-600 flex items-center justify-between gap-2">
                      <span class="truncate">{{ $pf['caption'] ?? '—' }}</span>
                      <label class="inline-flex items-center gap-1">
                        <input type="checkbox" name="remove_proofs[]" value="{{ $i }}" class="rounded">
                        <span>Remove</span>
                      </label>
                    </figcaption>
                  </figure>
                @endforeach
              </div>
            @endif
          </div>

          <div class="flex justify-end gap-2">
            <a href="{{ route('service_requests.index') }}" class="inline-flex justify-center min-w-[90px] px-4 py-2 rounded-full border text-sm text-[#0B2B5B] hover:bg-gray-50">Cancel</a>
            <button class="inline-flex justify-center min-w-[120px] px-5 py-2 rounded-full bg-[#0B2B5B] text-white text-sm font-semibold hover:brightness-105">Save Changes</button>
          </div>
        </form>

        <p class="mt-4 text-xs text-gray-500">
          Notes: Worker select sends HEX; controller uses <code>hex2bin()</code>. Proofs are stored in <code>service_requests.proofs</code> JSON.
        </p>
      </div>
    </main>
  </div>

  <footer class="bg-[#0B2B5B] h-6"></footer>
</div>
</body>
</html>
