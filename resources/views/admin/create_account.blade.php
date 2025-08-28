<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Bulan Water District — Create New Account</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"/>

  <style>body { font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }</style>
</head>
<body class="bg-white">
  <div class="w-screen h-screen grid grid-rows-[auto,1fr,auto]">

  @include('admin.topbar')

    <!-- Content Row -->
    <div class="grid grid-cols-[18rem,1fr] min-h-0">
    @include('admin.sidebar', ['active' => 'service_requests'])


      <!-- Main -->
      <main class="overflow-auto">
        <div class="mx-auto max-w-[1180px] px-6 md:px-10 py-8 md:py-10">

          @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-red-700">
              <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <h1 class="text-[#0B2B5B] text-center font-extrabold leading-tight text-[38px] md:text-[60px] mb-6">
            Create New Account
          </h1>

          <form action="{{ route('admin.accounts.store') }}" method="post" enctype="multipart/form-data"
                class="grid gap-x-14 gap-y-7 md:grid-cols-2">
            @csrf

            <!-- Avatar -->
            <div class="md:col-span-2 flex flex-col items-center mb-2">
              <div class="h-44 w-44 rounded-full bg-[#7FA6E1] grid place-items-center ring-4 ring-[#7FA6E1]/20">
                <i class="fas fa-user text-white text-6xl opacity-90"></i>
              </div>
              <label for="photo" class="mt-4 inline-flex items-center gap-2 px-5 py-2 rounded-full bg-[#0B2B5B] text-white
                                    font-semibold shadow-[0_3px_0_#0a2a5a] hover:brightness-110 cursor-pointer">
                <i class="fas fa-cloud-upload-alt"></i> Upload a Photo
              </label>
              <input id="photo" name="photo" type="file" accept="image/*" class="sr-only"/>
            </div>

            <!-- LEFT -->
            <div class="space-y-7">
              <div>
                <label for="full_name" class="block text-[15px] font-semibold mb-2 text-[#111]">Full Name:</label>
                <input id="full_name" name="full_name" type="text" required
                       placeholder="Last Name, First Name, Middle Name, Suffix"
                       value="{{ old('full_name') }}"
                       class="w-full h-12 rounded-lg border border-[#9BB4F3] bg-white px-4 text-[#0B2B5B] placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]" />
              </div>

              <div>
                <label for="role" class="block text-[15px] font-semibold mb-2 text-[#111]">Role</label>
                <select id="role" name="role" required
                        class="w-full h-12 rounded-lg border border-[#9BB4F3] bg-white px-4 text-[#0B2B5B]
                               focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]">
                  <option value="user" {{ old('role')==='user' ? 'selected' : '' }}>User</option>
                  <option value="service_worker" {{ old('role')==='service_worker' ? 'selected' : '' }}>Service Worker</option>
                  <option value="admin" {{ old('role')==='admin' ? 'selected' : '' }}>Admin</option>
                </select>
              </div>

              <div>
                <label for="public_id" class="block text-[15px] font-semibold mb-2 text-[#111]">
                  User ID (optional; 4–6 A–Z/0–9)
                </label>
                <input id="public_id" name="public_id" type="text" inputmode="text"
                       minlength="4" maxlength="6" pattern="[A-Za-z0-9]{4,6}"
                       placeholder="Leave empty to auto-generate"
                       value="{{ old('public_id') }}"
                       class="w-full h-12 rounded-lg border border-[#9BB4F3] bg-white px-4 text-[#0B2B5B]
                              focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]" />
              </div>
            </div>

            <!-- RIGHT -->
            <div class="space-y-7">
              <div>
                <label for="email" class="block text-[15px] font-semibold mb-2 text-[#111]">Email:</label>
                <input id="email" name="email" type="email" placeholder="example@gmail.com"
                       value="{{ old('email') }}"
                       class="w-full h-12 rounded-lg border border-[#9BB4F3] bg-white px-4 text-[#0B2B5B]
                              focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]" />
              </div>

              <div>
                <label for="password" class="block text-[15px] font-semibold mb-2 text-[#111]">Password:</label>
                <input id="password" name="password" type="password" minlength="8" required
                       placeholder="Must have at least 8 characters"
                       class="w-full h-12 rounded-lg border border-[#9BB4F3] bg-white px-4 text-[#0B2B5B]
                              focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]" />
              </div>

              <div>
                <label for="phone" class="block text-[15px] font-semibold mb-2 text-[#111]">Phone Number:</label>
                <input id="phone" name="phone" type="tel" placeholder="091-2345-6789"
                       value="{{ old('phone') }}"
                       class="w-full h-12 rounded-lg border border-[#9BB4F3] bg-white px-4 text-[#0B2B5B]
                              focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]" />
              </div>

              <div>
                <label for="address" class="block text-[15px] font-semibold mb-2 text-[#111]">Address:</label>
                <input id="address" name="address" type="text" placeholder="Purok/Street, Barangay"
                       value="{{ old('address') }}"
                       class="w-full h-12 rounded-lg border border-[#9BB4F3] bg-white px-4 text-[#0B2B5B]
                              focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]" />
              </div>
            </div>

            <!-- Actions -->
            <div class="md:col-span-2 mt-4 flex justify-center gap-10">
              <a href="{{ route('admin.accounts.index') }}"
                 class="px-8 py-3 rounded-full bg-[#E11D2A] text-white font-semibold shadow-sm hover:brightness-95">
                Cancel
              </a>
              <button type="submit"
                      class="px-8 py-3 rounded-full bg-[#0B2B5B] text-white font-semibold shadow-sm hover:brightness-110">
                Create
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
