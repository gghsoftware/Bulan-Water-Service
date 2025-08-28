<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Bulan Water District — Manage Accounts</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body{font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,sans-serif}
    .status-pill{
      display:inline-flex;align-items:center;justify-content:center;
      border-radius:9999px;padding:.5rem 1.25rem;font-weight:600;font-size:.875rem;
      border:1px solid #c7d5f5;background:#dbe5f7;color:#111827;transition:.15s;
    }
    .status-pill.active{ background:#2B6AC9;color:#fff;border-color:#1B4A8A; }
  </style>
</head>
<body class="bg-white overflow-hidden">
  <div class="w-screen h-screen min-h-0 grid grid-rows-[auto,1fr,auto]">
@include('admin.topbar')

<div class="grid grid-cols-[18rem,1fr] min-h-0">
   @include('admin.sidebar', ['active' => 'service_requests'])


      <main class="overflow-auto bg-white">
        <div class="mx-auto max-w-[1200px] px-6 md:px-10 py-8 md:py-10">
          <h1 class="text-[#0B2B5B] font-extrabold leading-tight text-4xl md:text-6xl mb-6">Manage Accounts</h1>

          @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 text-green-800 px-4 py-3">
              {{ session('success') }}
            </div>
          @endif

          <a href="{{ route('admin.accounts.create', [], false) }}"
             class="inline-flex items-center gap-3 bg-[#2B6AC9] text-white text-lg font-semibold px-6 py-3 rounded-xl border border-[#1B4A8A] shadow-sm hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-[#2B6AC9]/50">
            <span class="grid place-items-center h-10 w-10 rounded-lg bg-white/10 border border-[#1B4A8A]">
              <i class="far fa-edit text-xl"></i>
            </span>
            Create New Account
          </a>

          <form method="GET" class="mt-6 mb-4 flex flex-wrap gap-3">
            <input name="q" value="{{ request('q') }}" placeholder="Search name / ID / email / address"
                   class="h-11 flex-1 min-w-[240px] rounded-lg border border-[#9BB4F3] px-4 focus:outline-none focus:ring-2 focus:ring-[#2B6AC9]">
            <select name="role" class="h-11 rounded-lg border border-[#9BB4F3] px-3">
              <option value="">All roles</option>
              @foreach (['admin'=>'Admin','service_worker'=>'Service Worker','user'=>'User'] as $k=>$v)
                <option value="{{ $k }}" @selected(request('role')===$k)>{{ $v }}</option>
              @endforeach
            </select>
            <select name="status" class="h-11 rounded-lg border border-[#9BB4F3] px-3">
              <option value="">All status</option>
              <option value="active"   @selected(request('status')==='active')>Active</option>
              <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
            </select>
            <button class="px-5 rounded-lg bg-[#05254C] text-white font-semibold">Filter</button>
          </form>

          <div class="mt-2 w-full overflow-x-auto rounded-lg border border-black/10">
            <table class="min-w-full divide-y divide-black/10">
              <thead class="bg-gray-50">
                <tr class="text-left">
                  <th class="px-4 py-3 font-semibold text-gray-600">Name</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">Role</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">ID</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">Status</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">Edit</th>
                  <th class="px-4 py-3 font-semibold text-gray-600">Delete</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-black/5">
                @forelse ($users as $u)
                  <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 whitespace-nowrap">
                      {{ $u->full_name ?: trim(($u->last_name ?? '').', '.($u->first_name ?? '')) }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                      @if($u->role==='service_worker') Service Worker
                      @elseif($u->role==='admin') Admin
                      @else User @endif
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">{{ $u->public_id }}</td>
                    <td class="px-4 py-4">
                      <span class="status-pill {{ $u->status==='active' ? 'active' : '' }}" role="status">
                        {{ ucfirst($u->status) }}
                      </span>
                    </td>
                    <td class="px-4 py-4">
                      <a href="{{ route('admin.accounts.edit', $u, false) }}"
                         class="text-green-600 hover:text-green-700" aria-label="Edit {{ $u->public_id }}">
                        <i class="fas fa-pen"></i>
                      </a>
                    </td>
                    <td class="px-4 py-4">
                      <form method="POST" action="{{ route('admin.accounts.destroy', $u, false) }}"
                            onsubmit="return confirm('Delete {{ $u->public_id }}?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:text-red-700" type="submit" aria-label="Delete {{ $u->public_id }}">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No accounts found.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="mt-4">
            {{ $users->onEachSide(1)->links() }}
          </div>
        </div>
      </main>
    </div>

    <footer class="bg-[#0B2B5B] h-6"></footer>
  </div>
</body>
</html>
