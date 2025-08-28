<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Bulan Water District — Service Requests</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style> body{font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,sans-serif} </style>
</head>
<body class="bg-white overflow-hidden">

<div class="w-screen h-screen min-h-0 grid grid-rows-[auto,1fr,auto]">

@include('admin.topbar')

  <!-- Content row -->
  <div class="grid grid-cols-[18rem,1fr] min-h-0">
    <!-- Sidebar -->
    @include('admin.sidebar', ['active' => 'service_requests'])

    <!-- Main -->
    <main class="overflow-auto bg-white">
      <div class="mx-auto max-w-[1180px] px-6 md:px-10 py-8 md:py-10">

        <div class="flex flex-wrap items-center justify-between gap-3">
          <h1 class="text-[#0B2B5B] font-extrabold leading-[1.05] text-[38px] md:text-[48px]">Service Requests</h1>

          <!-- Filters -->
          <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search (name / ID / problem)"
                   class="h-10 rounded-md border px-3" />
            <select name="urgency" class="h-10 rounded-md border px-3">
              <option value="">All urgency</option>
              @foreach(['low'=>'Low','medium'=>'Medium','high'=>'High'] as $k=>$v)
                <option value="{{ $k }}" @selected($urgency===$k)>{{ $v }}</option>
              @endforeach
            </select>
            <select name="status" class="h-10 rounded-md border px-3">
              <option value="">All status</option>
              @foreach(['open'=>'Open','assigned'=>'Assigned','in_progress'=>'In Progress','resolved'=>'Resolved','cancelled'=>'Cancelled'] as $k=>$v)
                <option value="{{ $k }}" @selected($status===$k)>{{ $v }}</option>
              @endforeach
            </select>
            <select name="sort" class="h-10 rounded-md border px-3">
              <option value="recent"  @selected($sort==='recent')>Newest</option>
              <option value="oldest"  @selected($sort==='oldest')>Oldest</option>
              <option value="id"      @selected($sort==='id')>ID</option>
            </select>
            <button class="h-10 px-4 rounded-md bg-[#2B6AC9] text-white font-semibold">Apply</button>
          </form>
        </div>

        @if(session('success'))
          <div class="mt-4 rounded-lg border border-green-300 bg-green-50 p-3 text-green-800">{{ session('success') }}</div>
        @endif

        <!-- Table -->
        <div class="mt-6 w-full overflow-x-auto">
          <table class="min-w-full">
            <thead>
              <tr class="text-left text-gray-500 font-extrabold">
                <th class="px-2 py-3 w-12">#</th>
                <th class="px-2 py-3 w-24">ID</th>
                <th class="px-2 py-3">Customer Name</th>
                <th class="px-2 py-3">Type of Problem</th>
                <th class="px-2 py-3">Urgency</th>
                <th class="px-2 py-3">Status</th>
                <th class="px-2 py-3 w-48">Actions</th>
              </tr>
            </thead>
            <tbody class="text-[18px] md:text-[19px]">
              @forelse($requests as $i => $r)
                <tr class="align-top border-t">
                  <td class="px-2 py-3">{{ $requests->firstItem() + $i }}</td>
                  <td class="px-2 py-3">{{ $r->public_id }}</td>
                  <td class="px-2 py-3 whitespace-nowrap">{{ $r->customer_name }}</td>
                  <td class="px-2 py-3 whitespace-nowrap">{{ $r->problem_type }}</td>
                  <td class="px-2 py-3">
                    <span class="inline-flex items-center gap-3">
                      <span class="h-3.5 w-3.5 rounded-full {{ $r->urgency_color }}"></span>
                      <span class="font-semibold capitalize">{{ $r->urgency }}</span>
                    </span>
                  </td>
                  <td class="px-2 py-3 capitalize">{{ str_replace('_',' ', $r->status) }}</td>
                  <td class="px-2 py-3">
  <div class="flex justify-center gap-2">
    <a href="{{ route('service_requests.show', $r) }}"
       class="inline-flex justify-center min-w-[70px] px-3 py-1.5 rounded-full border text-sm text-[#0B2B5B] hover:bg-gray-50">
      View
    </a>
    <a href="{{ route('service_requests.edit', $r) }}"
       class="inline-flex justify-center min-w-[70px] px-3 py-1.5 rounded-full bg-blue-600 text-white text-sm hover:brightness-105">
      Edit
    </a>
    <form method="POST" action="{{ route('service_requests.destroy', $r) }}" 
          onsubmit="return confirm('Delete this request?')">
      @csrf @method('DELETE')
      <button 
        class="inline-flex justify-center min-w-[70px] px-3 py-1.5 rounded-full bg-red-600 text-white text-sm hover:brightness-105">
        Delete
      </button>
    </form>
  </div>
</td>

                </tr>
              @empty
                <tr><td colspan="7" class="px-2 py-6 text-gray-500 text-center">No service requests found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-6">
          {{ $requests->links() }}
        </div>
      </div>
    </main>
  </div>

  <footer class="bg-[#0B2B5B] h-6"></footer>
</div>
</body>
</html>
