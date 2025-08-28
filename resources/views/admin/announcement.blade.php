<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Bulan Water District — Announcements</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style> body { font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, sans-serif; } </style>
</head>
<body class="bg-white overflow-hidden text-[18px] md:text-[19px]">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 z-50 bg-white text-[#0B2B5B] px-5 py-3 rounded">Skip to main content</a>

<div class="w-screen h-screen grid grid-rows-[auto,1fr,auto]">
@include('admin.topbar')

  <!-- Content -->
  <div class="grid grid-cols-[18rem,1fr] min-h-0">
    <!-- Sidebar -->
    @include('admin.sidebar', ['active' => 'service_requests'])


    <!-- Main -->
    <main id="main" class="overflow-auto p-10 md:p-14 bg-white">
      <h1 class="text-[40px] md:text-[48px] leading-tight font-extrabold text-[#0B2B5B] mb-6">Announcements</h1>
      <a href="{{ route('announcements.create') }}" class="inline-flex items-center gap-3 bg-[#2B6AC9] text-white font-semibold px-6 py-3 rounded-full border border-[#1B4A8A] shadow-sm hover:brightness-95">
        <i class="far fa-edit"></i> Create New Announcement
      </a>
      @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-green-800">{{ session('success') }}</div>
      @endif

      @forelse($announcements as $a)
        <section class="mt-10 first:mt-0">
          <h2 class="sr-only">{{ $a->title }}</h2>
          <div class="grid gap-10 md:grid-cols-[560px,1fr] items-start">
            <!-- Poster -->
            <article class="rounded-lg border border-[#2B6AC9] p-6">
              <div class="bg-[#2B6AC9] text-white text-2xl md:text-4xl font-extrabold text-center py-3 rounded">IMPORTANT</div>
              <div class="mt-4 text-center">
                <div class="font-extrabold text-xl md:text-2xl tracking-wide">»» ANNOUNCEMENT ««</div>
                <div class="mt-3 font-semibold text-lg md:text-xl">{{ $a->title }}</div>
                <p class="mt-4 text-base leading-relaxed text-gray-700">{{ \Illuminate\Support\Str::limit($a->description, 240) }}</p>
                @if($a->image_url)
                  <img src="{{ $a->image_url }}" alt="" class="mt-4 mx-auto rounded">
                @endif
              </div>
              <div class="mt-6 h-3 bg-[#2B6AC9] rounded"></div>
            </article>

            <!-- Text summary -->
            <article class="max-w-[70ch]">
              <p class="text-gray-700 mb-2 text-lg">{{ $a->date->format('F d, Y') }}</p>
              <h3 class="text-[#2B6AC9] font-extrabold text-3xl md:text-4xl mb-4">
                <a href="{{ route('announcements.show', $a) }}" class="hover:underline">{{ $a->title }}</a>
              </h3>
              <p class="text-gray-800 leading-relaxed text-xl">{{ $a->description }}</p>
              <div class="mt-6 flex gap-2">
                <a href="{{ route('announcements.edit', $a) }}" class="px-4 py-2 rounded-full bg-blue-600 text-white text-sm">Edit</a>
                <form method="POST" action="{{ route('announcements.destroy', $a) }}" onsubmit="return confirm('Delete this announcement?')">
                  @csrf @method('DELETE')
                  <button class="px-4 py-2 rounded-full bg-red-600 text-white text-sm">Delete</button>
                </form>
              </div>
            </article>
          </div>
        </section>
      @empty
        <p class="text-gray-600">No announcements yet.</p>
      @endforelse

      <div class="mt-10">{{ $announcements->links() }}</div>
    </main>
  </div>
</div>
</body>
</html>
