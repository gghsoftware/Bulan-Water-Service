{{-- resources/views/announcements/edit.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Edit Announcement</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style> body { font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, sans-serif; } </style>
</head>
<body class="bg-white overflow-hidden text-[18px] md:text-[19px]">
<div class="w-screen h-screen grid grid-rows-[auto,1fr]">

  {{-- Topbar --}}
  @include('admin.topbar')

  {{-- Content row: sidebar + main MUST be wrapped in this grid --}}
  <div class="grid grid-cols-[18rem,1fr] min-h-0">
    {{-- Sidebar (mark Announcements active) --}}
    @include('admin.sidebar', ['active' => 'announcements'])

    {{-- Main --}}
    <main class="overflow-auto p-10 md:p-14 bg-white">
      <h1 class="text-[40px] md:text-[48px] font-extrabold text-[#0B2B5B] mb-6">Edit Announcement</h1>

      @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-green-800">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4 text-red-800">
          <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('announcements.update', $announcement) }}"
            method="POST"
            enctype="multipart/form-data"
            class="grid gap-10 md:grid-cols-2 items-start">
        @csrf
        @method('PUT')

        <div class="space-y-6">
          <div>
            <label for="title" class="block text-lg font-semibold text-black mb-2">Title</label>
            <input id="title" name="title" type="text"
                   value="{{ old('title', $announcement->title) }}" required
                   class="w-full h-12 rounded-lg border border-[#9BB4F3] px-4 text-[#0B2B5B] focus:outline-none focus:ring-2 focus:ring-[#2B6AC9]"/>
          </div>

          <div>
            <label for="date" class="block text-lg font-semibold text-black mb-2">Date</label>
            <input id="date" name="date" type="date"
                   value="{{ old('date', $announcement->date->format('Y-m-d')) }}" required
                   class="w-full h-12 rounded-lg border border-[#9BB4F3] px-4 text-[#0B2B5B] focus:outline-none focus:ring-2 focus:ring-[#2B6AC9]"/>
          </div>

          <div>
            <label for="description" class="block text-lg font-semibold text-black mb-2">Description</label>
            <textarea id="description" name="description" rows="8"
                      class="w-full rounded-lg border border-[#9BB4F3] p-4 text-[#0B2B5B] focus:outline-none focus:ring-2 focus:ring-[#2B6AC9]">{{ old('description', $announcement->description) }}</textarea>
          </div>
        </div>

        <div>
          <p class="text-lg font-semibold mb-3">Upload a Photo</p>

          @if($announcement->image_url)
            <img src="{{ $announcement->image_url }}" alt="Current photo"
                 class="mb-4 rounded max-h-60 object-contain border">
          @endif

          <input id="file" name="file" type="file" accept="image/*"
                 class="block w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#2B6AC9] file:text-white hover:file:brightness-95"/>
          <p class="mt-3 text-xs text-gray-500">Accepted: JPG, PNG (max 5MB).</p>

          <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('announcements.index') }}"
               class="px-6 py-3 rounded-full bg-gray-200 text-gray-900 font-semibold">Cancel</a>
            <button type="submit"
                    class="px-8 py-3 rounded-full bg-[#0B2B5B] text-white font-semibold hover:brightness-110">
              Save Changes
            </button>
          </div>
        </div>
      </form>
    </main>
  </div>
</div>
</body>
</html>
