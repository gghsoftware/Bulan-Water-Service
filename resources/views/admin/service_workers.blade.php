{{-- resources/views/admin/service_workers.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1"/>
  <title>Bulan Water District — Service Workers</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Icons & Font -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>

  <style> body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,sans-serif} </style>
</head>
<body class="bg-white overflow-hidden">
  <!-- Skip link -->
  <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 bg-white text-[#05254C] px-4 py-2 rounded">
    Skip to main content
  </a>

  <!-- App shell: topbar row + content row -->
  <div class="w-screen h-screen grid grid-rows-[auto,1fr] min-h-0">
    {{-- Topbar (full width) --}}
    @include('admin.topbar')

    {{-- Content: sidebar + main --}}
    <div class="grid grid-cols-[18rem,1fr] min-h-0">
      {{-- Sidebar (left column) --}}
      @include('admin.sidebar', ['active' => 'service_requests'])

      {{-- Main (right column, scrollable) --}}
      <main id="main" tabindex="-1" class="overflow-auto bg-white">
        <div class="mx-auto max-w-[1180px] px-6 md:px-10 py-8 md:py-10">
          <div class="flex items-start justify-between gap-3">
            <h1 class="text-[#05254C] font-extrabold leading-tight text-[34px] md:text-[42px]">
              Service Workers
            </h1>
            <form method="GET" class="w-full sm:w-auto sm:min-w-[420px] max-w-xl">
              <label class="sr-only" for="q">Search</label>
              <div class="flex gap-2">
                <input id="q" name="q" value="{{ $q ?? '' }}" placeholder="Search by ID, name, address or email"
                       class="w-full h-11 rounded-lg border border-[#9BB4F3] px-4 focus:outline-none focus:ring-2 focus:ring-[#2B6AC9]">
                <button class="px-5 rounded-lg bg-[#05254C] text-white font-semibold">Search</button>
              </div>
            </form>
          </div>

          <div class="mt-6 w-full overflow-x-auto rounded-lg border border-black/10">
            <table class="w-full text-sm divide-y divide-black/10">
              <thead class="bg-gray-50">
                <tr class="text-left">
                  <th class="px-4 py-3 font-semibold text-gray-600">ID</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">Name</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">Address</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">Phone</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">Email</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-black/5">
                @forelse ($workers as $w)
                  <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">{{ $w->public_id }}</td>
                    <td class="px-4 py-3">
                      {{ $w->full_name ?: trim(($w->last_name ?? '').', '.($w->first_name ?? '')) }}
                    </td>
                    <td class="px-4 py-3">{{ $w->address ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $w->phone ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $w->email ?? '—' }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No service workers found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="mt-4">
            {{ $workers->onEachSide(1)->links() }}
          </div>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
