{{-- resources/views/admin/edit_account.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Edit Account — {{ $user->public_id }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
  </style>
</head>
<body class="bg-white overflow-hidden">
  <!-- App shell: header + content -->
  <div class="w-screen h-screen grid grid-rows-[auto,1fr]">
    {{-- Topbar --}}
    @include('admin.topbar')

    {{-- Content row: sidebar + main --}}
    <div class="grid grid-cols-[18rem,1fr] min-h-0">
      {{-- Sidebar (set active correctly) --}}
      @include('admin.sidebar', ['active' => 'accounts'])

      {{-- Main content --}}
      <main class="overflow-auto p-6 md:p-10 bg-white">
        <div class="max-w-3xl">
          <h1 class="text-3xl md:text-4xl font-extrabold text-[#0B2B5B] mb-6">
            Edit Account — {{ $user->public_id }}
          </h1>

          @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg border border-red-300 bg-red-50 text-red-800">
              <ul class="list-disc ml-5">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
              </ul>
            </div>
          @endif

          <form method="POST"
                action="{{ route('admin.accounts.update', $user, false) }}"
                enctype="multipart/form-data"
                class="grid gap-4">
            @csrf @method('PUT')

            <label class="block">
              <span class="block text-sm font-semibold mb-1">Public ID (4–6 digits)</span>
              <input name="public_id" value="{{ old('public_id', $user->public_id) }}" required
                     class="w-full h-11 rounded-lg border px-3" />
            </label>

            <label class="block">
              <span class="block text-sm font-semibold mb-1">Full name</span>
              <input name="full_name" value="{{ old('full_name', $user->full_name) }}" required
                     class="w-full h-11 rounded-lg border px-3" />
            </label>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <label class="block">
                <span class="block text-sm font-semibold mb-1">Role</span>
                <select name="role" required class="w-full h-11 rounded-lg border px-3">
                  @foreach (['admin'=>'Admin','service_worker'=>'Service Worker','user'=>'User'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('role', $user->role)===$k)>{{ $v }}</option>
                  @endforeach
                </select>
              </label>

              <label class="block">
                <span class="block text-sm font-semibold mb-1">Status</span>
                <select name="status" required class="w-full h-11 rounded-lg border px-3">
                  @foreach (['active'=>'Active','inactive'=>'Inactive'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('status', $user->status)===$k)>{{ $v }}</option>
                  @endforeach
                </select>
              </label>

              <label class="block">
                <span class="block text-sm font-semibold mb-1">Email (optional)</span>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full h-11 rounded-lg border px-3" />
              </label>
            </div>

            <label class="block">
              <span class="block text-sm font-semibold mb-1">New Password (leave blank to keep)</span>
              <input type="password" name="password" minlength="8"
                     class="w-full h-11 rounded-lg border px-3" />
            </label>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <label class="block">
                <span class="block text-sm font-semibold mb-1">Phone (optional)</span>
                <input name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full h-11 rounded-lg border px-3" />
              </label>
              <label class="block">
                <span class="block text-sm font-semibold mb-1">Address (optional)</span>
                <input name="address" value="{{ old('address', $user->address) }}"
                       class="w-full h-11 rounded-lg border px-3" />
              </label>
            </div>

            <label class="block">
              <span class="block text-sm font-semibold mb-1">Photo (optional)</span>
              <input type="file" name="photo" accept="image/*"/>
            </label>

            <div class="mt-4 flex flex-wrap gap-3">
              <a href="{{ route('admin.accounts.index', [], false) }}"
                 class="px-4 py-2 rounded-full border text-[#0B2B5B] hover:bg-gray-50">
                Cancel
              </a>
              <button class="px-5 py-2 rounded-full bg-blue-700 text-white font-semibold hover:brightness-105">
                Save Changes
              </button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
