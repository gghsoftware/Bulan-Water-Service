{{-- resources/views/admin/view_request.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Bulan Water District — Request {{ $requestItem->public_id }}</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
    .pill{display:inline-flex;align-items:center;gap:.5rem;border-radius:9999px;padding:.25rem .65rem;font-weight:600;font-size:.8rem}
    .pill-urg-low{background:#E9F9EF;color:#166534;border:1px solid #bbefd0}
    .pill-urg-med{background:#FFF3E6;color:#9a3412;border:1px solid #ffd7b0}
    .pill-urg-high{background:#FEE2E2;color:#991b1b;border:1px solid #f7b4b4}
    .pill-dot{width:.55rem;height:.55rem;border-radius:9999px}
    .dot-low{background:#22c55e}.dot-med{background:#fb923c}.dot-high{background:#ef4444}
    .pill-status{background:#EEF2FF;color:#1e3a8a;border:1px solid #dbe4ff}
  </style>
</head>
<body class="bg-white overflow-hidden">
  <!-- App shell -->
  <div class="w-screen h-screen grid grid-rows-[auto,1fr,auto]">
    {{-- Top bar row --}}
    @include('admin.topbar')

    {{-- Content row: sidebar + main --}}
    <div class="grid grid-cols-[18rem,1fr] min-h-0">
      {{-- Sidebar --}}
      @include('admin.sidebar', ['active' => 'service_requests'])

      {{-- Main --}}
      <main class="overflow-auto">
        <div class="mx-auto max-w-[1180px] px-6 md:px-10 py-8 md:py-10">
          <div class="flex items-center gap-2 mb-4">
            <a href="{{ route('service_requests.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-[#1B4A8A] bg-white px-4 py-2 text-sm font-semibold text-[#0B2B5B] hover:bg-gray-50">
              <i class="fas fa-arrow-left"></i> Back to list
            </a>
          </div>

          <!-- Title + actions -->
          <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
              <h1 class="text-[#0B2B5B] font-extrabold leading-tight text-[34px] md:text-[42px]">
                Request {{ $requestItem->public_id }}
              </h1>
              <p class="text-gray-600 text-sm mt-1">
                Created {{ $requestItem->created_at?->format('M d, Y g:i A') ?? '—' }}
                • Updated {{ $requestItem->updated_at?->format('M d, Y g:i A') ?? '—' }}
              </p>
            </div>
            <div class="flex flex-wrap gap-2">
              <a href="{{ route('service_requests.edit', $requestItem) }}"
                 class="inline-flex justify-center min-w-[90px] px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-semibold hover:brightness-105">
                <i class="far fa-edit mr-2"></i>Edit
              </a>
              <form method="POST" action="{{ route('service_requests.destroy', $requestItem) }}"
                    onsubmit="return confirm('Delete this request?')">
                @csrf @method('DELETE')
                <button
                  class="inline-flex justify-center min-w-[90px] px-4 py-2 rounded-full bg-red-600 text-white text-sm font-semibold hover:brightness-105">
                  <i class="far fa-trash-alt mr-2"></i>Delete
                </button>
              </form>
            </div>
          </div>

          <!-- Card -->
          <section class="mt-6 rounded-2xl bg-white border border-gray-200 shadow-sm p-6 md:p-8">
            <div class="grid gap-10 md:grid-cols-12">
              <!-- LEFT: Proofs (JSON) or placeholder -->
              <div class="md:col-span-5">
                @php $proofs = is_array($requestItem->proofs) ? $requestItem->proofs : []; @endphp

                @if(count($proofs))
                  <div class="grid grid-cols-2 gap-3">
                    @foreach($proofs as $pf)
                      <figure class="border rounded-xl overflow-hidden">
                        <img src="{{ asset('storage/'.$pf['file_path']) }}" alt="{{ $pf['caption'] ?? '' }}" class="w-full h-40 object-cover">
                        @if(!empty($pf['caption']))
                          <figcaption class="px-2 py-1 text-xs text-gray-600">{{ $pf['caption'] }}</figcaption>
                        @endif
                      </figure>
                    @endforeach
                  </div>
                @else
                  <div class="w-full h-64 md:h-72 rounded-2xl overflow-hidden bg-gradient-to-br from-[#E8F0FF] to-white grid place-items-center">
                    <div class="text-[#2B6AC9] text-center">
                      <i class="fas fa-tools text-5xl"></i>
                      <div class="mt-3 font-semibold">No attachments available</div>
                    </div>
                  </div>
                @endif

                <div class="mt-6 grid grid-cols-2 gap-4 max-w-md">
                  @php
                    $urgPill = $requestItem->urgency === 'high' ? 'pill-urg-high' : ($requestItem->urgency==='medium' ? 'pill-urg-med' : 'pill-urg-low');
                    $dot = $requestItem->urgency === 'high' ? 'dot-high' : ($requestItem->urgency==='medium' ? 'dot-med' : 'dot-low');
                  @endphp
                  <div>
                    <div class="text-gray-500 font-extrabold">Urgency</div>
                    <div class="mt-2">
                      <span class="pill {{ $urgPill }}">
                        <span class="pill-dot {{ $dot }}"></span>
                        <span class="capitalize">{{ $requestItem->urgency }}</span>
                      </span>
                    </div>
                  </div>
                  <div>
                    <div class="text-gray-500 font-extrabold">Status</div>
                    <div class="mt-2">
                      <span class="pill pill-status capitalize">{{ str_replace('_', ' ', $requestItem->status) }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- RIGHT: Details -->
              <div class="md:col-span-7">
                <dl class="grid grid-cols-[10rem,1fr] gap-y-4">
                  <dt class="text-gray-500 font-extrabold">Task ID</dt>
                  <dd class="text-[#0B2B5B] font-semibold">{{ $requestItem->public_id }}</dd>

                  <dt class="text-gray-500 font-extrabold">Customer</dt>
                  <dd class="text-[#0B2B5B] font-semibold">{{ $requestItem->customer_name }}</dd>

                  <dt class="text-gray-500 font-extrabold">Problem</dt>
                  <dd class="text-[#0B2B5B] font-semibold whitespace-nowrap">{{ $requestItem->problem_type }}</dd>

                  <dt class="text-gray-500 font-extrabold">Address</dt>
                  <dd class="text-[#0B2B5B] font-semibold">{{ $requestItem->address ?: '—' }}</dd>

                  <dt class="text-gray-500 font-extrabold">Assigned Date</dt>
                  <dd class="text-[#0B2B5B] font-semibold">{{ $requestItem->assigned_date_formatted ?? '—' }}</dd>

                  <dt class="text-gray-500 font-extrabold">Started Time</dt>
                  <dd class="text-[#0B2B5B] font-semibold">{{ $requestItem->started_time_formatted ?? '—' }}</dd>

                  <dt class="text-gray-500 font-extrabold">Finished Time</dt>
                  <dd class="text-[#0B2B5B] font-semibold">{{ $requestItem->finished_time_formatted ?? '—' }}</dd>

                  <dt class="text-gray-500 font-extrabold">Service Worker</dt>
                  <dd class="text-[#0B2B5B] font-semibold">
                    {{ $requestItem->worker?->full_name
                        ?? trim(($requestItem->worker?->first_name ?? '').' '.($requestItem->worker?->last_name ?? ''))
                        ?: $requestItem->worker?->public_id
                        ?? '—' }}
                  </dd>

                  <dt class="text-gray-500 font-extrabold">Created</dt>
                  <dd class="text-[#0B2B5B] font-semibold">{{ $requestItem->created_at?->format('M d, Y g:i A') ?? '—' }}</dd>

                  <dt class="text-gray-500 font-extrabold">Updated</dt>
                  <dd class="text-[#0B2B5B] font-semibold">{{ $requestItem->updated_at?->format('M d, Y g:i A') ?? '—' }}</dd>
                </dl>

                <div class="mt-6">
                  <div class="text-gray-500 font-extrabold mb-2">Description</div>
                  <p class="text-gray-800 leading-relaxed">
                    {{ $requestItem->description ?: '—' }}
                  </p>
                </div>
              </div>
            </div>
          </section>
        </div>
      </main>
    </div>

    {{-- Footer row --}}
    <footer class="bg-[#0B2B5B] h-6"></footer>
  </div>
</body>
</html>
