<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Bulan Water District — Create Announcement</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style> body { font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, sans-serif; } </style>
</head>
<body class="bg-white overflow-hidden text-[18px] md:text-[19px]">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 z-50 bg-white text-[#0B2B5B] px-5 py-3 rounded">Skip to main content</a>

<div class="w-screen h-screen grid grid-rows-[auto,1fr,auto]">
  <!-- Header -->
@include('admin.topbar')

  <!-- Content row -->
  <div class="grid grid-cols-[18rem,1fr] min-h-0">

    <!-- Sidebar -->
    @include('admin.sidebar', ['active' => 'service_requests'])


    <!-- Main -->
    <main id="main" class="overflow-auto p-10 md:p-14 bg-white">
      <h1 class="text-[40px] md:text-[64px] leading-tight font-extrabold text-[#0B2B5B] mb-10">Create Announcement</h1>

      {{-- Errors --}}
      @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4 text-red-800">
          <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('announcements.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-10 md:grid-cols-2 items-start">
        @csrf

        <div class="space-y-6">
          <div>
            <label for="title" class="block text-lg font-semibold text-black mb-2">Title</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" placeholder="Ex: Water Service Interruption" required
                   class="w-full h-12 rounded-lg border border-[#9BB4F3] px-4 text-[#0B2B5B] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]"/>
          </div>

          <div>
            <label for="date" class="block text-lg font-semibold text-black mb-2">Date</label>
            <input id="date" name="date" type="date" value="{{ old('date') }}" required
                   class="w-full h-12 rounded-lg border border-[#9BB4F3] px-4 text-[#0B2B5B] focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]"/>
          </div>

          <div>
            <label for="description" class="block text-lg font-semibold text-black mb-2">Description</label>
            <textarea id="description" name="description" rows="8" placeholder="Enter a description of the announcement"
                      class="w-full rounded-lg border border-[#9BB4F3] p-4 text-[#0B2B5B] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]">{{ old('description') }}</textarea>
          </div>
        </div>

        <div>
          <p class="text-lg font-semibold mb-3">Upload a Photo</p>
          <div class="rounded-xl border-2 border-dashed border-[#9BB4F3] bg-gray-50/60 h-[280px] grid place-items-center text-center px-6">
            <input id="file" name="file" type="file" accept="image/*" class="block w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#2B6AC9] file:text-white hover:file:brightness-95"/>
            <p class="mt-3 text-xs text-gray-500">Accepted: JPG, PNG (max 5MB).</p>
          </div>

          <div class="mt-6 flex gap-3">
            <a href="{{ route('announcements.index') }}" class="px-6 py-3 rounded-full bg-[#E11D2A] text-white font-semibold">Cancel</a>
            <button type="submit" class="px-8 py-3 rounded-full bg-[#0B2B5B] text-white font-semibold hover:brightness-110">Create</button>
          </div>
        </div>
      </form>
    </main>
  </div>
</div>
</body>
</html>
