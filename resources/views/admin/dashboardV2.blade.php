<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Bulan Water District Dashboard</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Icons & Font -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/>

  <style>
    body { font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
  </style>
</head>
<body class="bg-white overflow-hidden"><!-- prevent page-level double scroll -->
  <!-- Skip link -->
  <a href="#main-content"
     class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 bg-white text-[#0C2A56] px-4 py-2 rounded">
    Skip to main content
  </a>

  <!-- App container: fills the entire screen -->
  <div class="w-screen h-screen min-h-0 bg-white flex flex-col md:flex-row"><!-- min-h-0 allows inner scroll areas -->

    <!-- Sidebar -->
    <aside class="bg-[#2563EB] text-white w-full md:w-64 flex-shrink-0 flex flex-col
                   md:sticky md:top-0 md:h-screen overflow-y-auto"><!-- sticky + own scroll -->
      <div class="bg-[#0C2A56] flex items-center gap-3 px-4 py-3">
        <img src="https://storage.googleapis.com/a1aa/image/8c8f273a-b34e-4084-059d-a996543f4544.jpg"
             alt="Bulan Water District logo" class="w-10 h-10 rounded-full"/>
        <h1 class="font-extrabold text-lg select-none">Bulan Water District</h1>
      </div>

      <nav aria-label="Primary" class="mt-2">
        <ul class="flex flex-col space-y-1 text-base font-medium">
          <li>
            <a href="#"
               aria-current="page"
               class="flex items-center gap-3 bg-[#1E40AF] px-4 py-3 cursor-pointer select-none">
              <i class="far fa-clock text-xl" aria-hidden="true"></i>
              <span>Dashboard</span>
              <i class="fas fa-angle-double-right ml-auto" aria-hidden="true"></i>
            </a>
          </li>
          <li>
            <a href="#" class="flex items-center gap-3 px-4 py-3 cursor-pointer select-none hover:bg-[#1E40AF]">
              <i class="fas fa-bullhorn text-xl" aria-hidden="true"></i>
              <span>Create Announcement</span>
            </a>
          </li>
          <li>
            <a href="#" class="flex items-center gap-3 px-4 py-3 cursor-pointer select-none hover:bg-[#1E40AF]">
              <i class="fas fa-user-cog text-xl" aria-hidden="true"></i>
              <span>Manage Accounts</span>
            </a>
          </li>
          <li>
            <a href="#" class="flex items-center gap-3 px-4 py-3 cursor-pointer select-none hover:bg-[#1E40AF]">
              <i class="fas fa-user text-xl" aria-hidden="true"></i>
              <span>Service Workers</span>
            </a>
          </li>
          <li>
            <a href="#" class="flex items-center gap-3 px-4 py-3 cursor-pointer select-none hover:bg-[#1E40AF]">
              <i class="fas fa-tint text-xl" aria-hidden="true"></i>
              <span>Service Requests</span>
            </a>
          </li>
          <li>
            <a href="#" class="flex items-center gap-3 px-4 py-3 cursor-pointer select-none hover:bg-[#1E40AF]">
              <i class="fas fa-sign-out-alt text-xl" aria-hidden="true"></i>
              <span>Logout</span>
            </a>
          </li>
        </ul>
      </nav>
    </aside>

    <!-- Right side: header + content; fills remaining space -->
    <div class="flex-1 min-w-0 min-h-0 flex flex-col bg-white overflow-hidden"><!-- own scroll container -->

      <!-- Top bar -->
      <header class="bg-[#0C2A56] flex justify-end items-center px-6 py-3 text-white shrink-0
                     sticky top-0 z-10"><!-- stays visible on scroll -->
        <div class="flex items-center gap-8">
          <button type="button" aria-label="Notifications"
                  class="text-[#3B82F6] text-2xl hover:text-white focus:outline-none focus:ring-2 focus:ring-white/60 rounded">
            <i class="fas fa-bell" aria-hidden="true"></i>
          </button>
          <button type="button" aria-label="Account"
                  class="w-12 h-12 rounded-full bg-[#7DA3F5] grid place-items-center focus:outline-none focus:ring-2 focus:ring-white/60">
            <i class="fas fa-user text-[#0C2A56] text-2xl" aria-hidden="true"></i>
          </button>
        </div>
      </header>

      <!-- Main content (scrolls as needed) -->
      <main id="main-content" tabindex="-1"
            class="flex-1 min-w-0 min-h-0 overflow-auto p-8">
        <h2 class="text-4xl font-extrabold text-[#0C2A56] mb-8 select-none">Dashboard</h2>

        <!-- Stat cards -->
        <section aria-labelledby="stats-title" class="mb-10 max-w-3xl">
          <h3 id="stats-title" class="sr-only">Key statistics</h3>
          <div class="flex flex-col sm:flex-row gap-6">
            <div class="flex items-center gap-4 bg-[#2563EB] text-white rounded-lg px-6 py-4 border border-black/30">
              <i class="far fa-clipboard text-3xl" aria-hidden="true"></i>
              <span class="text-lg font-medium flex-1 select-none">Today’s Service Requests</span>
              <span class="text-lg font-semibold select-none">4</span>
            </div>
            <div class="flex items-center gap-4 bg-[#E5E7EB] text-black rounded-lg px-6 py-4 border border-black/30">
              <i class="far fa-clock text-3xl text-[#FBBF24]" aria-hidden="true"
                 style="stroke-width:2; stroke: currentColor; fill: none"></i>
              <span class="text-lg font-medium select-none">Pending Service Requests</span>
              <span class="text-lg font-semibold select-none">4</span>
            </div>
          </div>
        </section>

        <!-- Service list as a table (same visual tone) -->
        <section aria-labelledby="services-title" class="w-full max-w-none">
          <h3 id="services-title" class="sr-only">Service Requests</h3>
          <div class="w-full overflow-x-auto rounded-lg border border-black/10">
            <table class="w-full divide-y divide-black/10">
              <thead class="bg-gray-50">
                <tr class="text-left">
                  <th scope="col" class="px-4 py-3 font-semibold text-gray-600">Service Request ID</th>
                  <th scope="col" class="px-4 py-3 font-semibold text-gray-600">Customer Name</th>
                  <th scope="col" class="px-4 py-3 font-semibold text-gray-600">Type of Problem</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-black/5">
                <tr class="hover:bg-gray-50">
                  <td class="px-4 py-3 select-text">0001</td>
                  <td class="px-4 py-3 select-text">Juana Dela Cruz</td>
                  <td class="px-4 py-3 select-text">Leakage – Service Line</td>
                </tr>
                <tr class="hover:bg-gray-50">
                  <td class="px-4 py-3 select-text">0002</td>
                  <td class="px-4 py-3 select-text">Jhon Doe</td>
                  <td class="px-4 py-3 select-text">Reconnection</td>
                </tr>
                <tr class="hover:bg-gray-50">
                  <td class="px-4 py-3 select-text">0003</td>
                  <td class="px-4 py-3 select-text">Maria Tan</td>
                  <td class="px-4 py-3 select-text">Leakage – Meter Stand</td>
                </tr>
                <tr class="hover:bg-gray-50">
                  <td class="px-4 py-3 select-text">0004</td>
                  <td class="px-4 py-3 select-text">Stephen Liao</td>
                  <td class="px-4 py-3 select-text">Leakage – Distribution Line</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
  </div>
</body>
</html>
