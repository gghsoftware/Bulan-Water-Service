<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1"/>
  <title>Create Service Request</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style> body{font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,sans-serif} </style>
</head>
<body class="bg-gray-50 overflow-hidden">

<div class="w-screen h-screen grid grid-rows-[auto,1fr,auto]">
  <!-- Header -->
@include('admin.topbar')

  <!-- Content row -->
  <div class="grid grid-cols-[18rem,1fr] min-h-0">
  @include('admin.sidebar', ['active' => 'service_requests'])


    <!-- Main -->
    <main class="overflow-auto bg-white">
      <div class="mx-auto max-w-[980px] px-6 md:px-10 py-8 md:py-10">
        <h1 class="text-[#0B2B5B] font-extrabold text-[34px] md:text-[42px] leading-tight mb-6">Create Service Request</h1>

        @if ($errors->any())
          <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-red-800">
            <ul class="list-disc ml-5">
              @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('service_requests.store') }}" class="grid gap-6 bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
          @csrf

          <div class="grid gap-4 md:grid-cols-3">
            <label class="block md:col-span-1">
              <span class="block text-sm font-semibold mb-1">Public ID (4–6 digits)</span>
              <input name="public_id" value="{{ old('public_id') }}" required
                     class="w-full h-11 rounded-xl border px-3" placeholder="0001"/>
            </label>

            <label class="block md:col-span-2">
              <span class="block text-sm font-semibold mb-1">Customer Name</span>
              <input name="customer_name" value="{{ old('customer_name') }}" required
                     class="w-full h-11 rounded-xl border px-3" placeholder="e.g., Juana Dela Cruz"/>
            </label>
          </div>

          <label class="block">
            <span class="block text-sm font-semibold mb-1">Type of Problem</span>
            <input name="problem_type" value="{{ old('problem_type') }}" required
                   class="w-full h-11 rounded-xl border px-3" placeholder="Leakage — Service Line"/>
          </label>

          <div class="grid gap-4 md:grid-cols-3">
            <label class="block">
              <span class="block text-sm font-semibold mb-1">Urgency</span>
              <select name="urgency" class="w-full h-11 rounded-xl border px-3" required>
                @foreach (['low'=>'Low','medium'=>'Medium','high'=>'High'] as $k=>$v)
                  <option value="{{ $k }}" @selected(old('urgency')===$k)>{{ $v }}</option>
                @endforeach
              </select>
            </label>

            <label class="block md:col-span-2">
              <span class="block text-sm font-semibold mb-1">Status</span>
              <select name="status" class="w-full h-11 rounded-xl border px-3" required>
                @foreach (['open'=>'Open','assigned'=>'Assigned','in_progress'=>'In Progress','resolved'=>'Resolved','cancelled'=>'Cancelled'] as $k=>$v)
                  <option value="{{ $k }}" @selected(old('status')===$k)>{{ $v }}</option>
                @endforeach
              </select>
            </label>
          </div>

          <label class="block">
            <span class="block text-sm font-semibold mb-1">Description (optional)</span>
            <textarea name="description" rows="5" class="w-full rounded-xl border px-3 py-2" placeholder="Add notes...">{{ old('description') }}</textarea>
          </label>

          <div class="flex justify-end gap-2">
            <a href="{{ route('service_requests.index') }}"
               class="inline-flex justify-center min-w-[90px] px-4 py-2 rounded-full border text-sm text-[#0B2B5B] hover:bg-gray-50">Cancel</a>
            <button class="inline-flex justify-center min-w-[120px] px-5 py-2 rounded-full bg-[#2B6AC9] text-white text-sm font-semibold hover:brightness-105">
              Create Request
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>

  <footer class="bg-[#0B2B5B] h-6"></footer>
</div>
</body>
</html>
