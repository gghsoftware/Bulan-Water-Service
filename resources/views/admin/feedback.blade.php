<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Bulan Water District — Service Requests (Feedback)</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Icons & Font -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"/>

  <style>
    body{font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,sans-serif}
    /* CSS-only star rating */
    .rating { display:inline-flex; flex-direction:row-reverse; gap:.35rem; }
    .rating input { position:absolute; opacity:0; }
    .rating label {
      cursor:pointer; font-size:1.35rem; line-height:1;
      color:#fbbf24; /* amber-400 (yellow stars, low emphasis by default) */
      opacity:.55; transition:opacity .15s ease, transform .05s ease;
    }
    .rating label:hover,
    .rating label:hover ~ label { opacity:1; transform:scale(1.02); }
    .rating input:checked ~ label { opacity:1; }
  </style>
</head>
<body class="bg-white overflow-hidden">
  <!-- App shell -->
  <div class="w-screen h-screen min-h-0 grid grid-rows-[auto,1fr,auto]">

    <!-- Header -->
    <header class="bg-[#0B2B5B] text-white h-16 px-6 md:px-8 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <img src="https://storage.googleapis.com/a1aa/image/853f4e63-a297-4f72-32b9-c32cee4b8f74.jpg" alt="Bulan Water District logo" class="h-10 w-10 rounded-full"/>
        <span class="text-2xl font-extrabold">Bulan Water District</span>
      </div>
      <div class="flex items-center gap-6">
        <button aria-label="Notifications" class="text-[#7FA6E1] hover:text-white text-2xl"><i class="fas fa-bell"></i></button>
        <button aria-label="Account" class="h-12 w-12 rounded-full bg-[#7FA6E1] grid place-items-center">
          <i class="fas fa-user text-[#0B2B5B] text-xl"></i>
        </button>
      </div>
    </header>

    <!-- Content row -->
    <div class="grid grid-cols-[16rem,1fr] min-h-0">
      <!-- Sidebar -->
      <aside class="bg-[#2B6AC9] text-white overflow-y-auto">
        <nav class="py-4">
          <ul class="text-lg">
            <li><a href="#" class="flex items-center gap-3 px-6 py-3 hover:bg-[#1B4A8A]"><i class="far fa-clock"></i>Dashboard</a></li>
            <li><a href="#" class="flex items-center gap-3 px-6 py-3 hover:bg-[#1B4A8A]"><i class="fas fa-bullhorn"></i>Create Announcement</a></li>
            <li><a href="#" class="flex items-center gap-3 px-6 py-3 hover:bg-[#1B4A8A]"><i class="fas fa-user-cog"></i>Manage Accounts</a></li>
            <li><a href="#" class="flex items-center gap-3 px-6 py-3 hover:bg-[#1B4A8A]"><i class="fas fa-user"></i>Service Workers</a></li>
            <li>
              <a href="#" aria-current="page" class="relative flex items-center gap-3 px-6 py-3 bg-[#1B4A8A] font-semibold">
                <i class="fas fa-tint"></i>Service Requests <span class="ml-auto text-xl">»»</span>
              </a>
            </li>
            <li><a href="#" class="flex items-center gap-3 px-6 py-3 hover:bg-[#1B4A8A]"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
          </ul>
        </nav>
      </aside>

      <!-- Main -->
      <main class="overflow-auto bg-white">
        <div class="mx-auto max-w-[1180px] px-6 md:px-10 py-8 md:py-10">
          <!-- Title -->
          <h1 class="text-[#0B2B5B] font-extrabold leading-[1.05] text-[38px] md:text-[60px] mb-6">
            Service Requests
          </h1>

          <!-- Overall Rating -->
          <section class="max-w-[760px]">
            <h2 class="text-[#2B6AC9] font-extrabold text-2xl md:text-[28px] mb-4">Overall Rating</h2>

            <!-- Row -->
            <div class="mb-4 flex items-center h-12 rounded-xl border border-[#9BB4F3] pl-4 pr-4">
              <span class="text-[#0B2B5B] font-semibold mr-4">Rate Service</span>
              <div class="rating ml-auto">
                <input id="rs-5" type="radio" name="rate-service" value="5"><label for="rs-5">★</label>
                <input id="rs-4" type="radio" name="rate-service" value="4"><label for="rs-4">★</label>
                <input id="rs-3" type="radio" name="rate-service" value="3"><label for="rs-3">★</label>
                <input id="rs-2" type="radio" name="rate-service" value="2"><label for="rs-2">★</label>
                <input id="rs-1" type="radio" name="rate-service" value="1"><label for="rs-1">★</label>
              </div>
            </div>

            <div class="mb-4 flex items-center h-12 rounded-xl border border-[#9BB4F3] pl-4 pr-4">
              <span class="text-[#0B2B5B] font-semibold mr-4">Service Worker</span>
              <div class="rating ml-auto">
                <input id="sw-5" type="radio" name="service-worker" value="5"><label for="sw-5">★</label>
                <input id="sw-4" type="radio" name="service-worker" value="4"><label for="sw-4">★</label>
                <input id="sw-3" type="radio" name="service-worker" value="3"><label for="sw-3">★</label>
                <input id="sw-2" type="radio" name="service-worker" value="2"><label for="sw-2">★</label>
                <input id="sw-1" type="radio" name="service-worker" value="1"><label for="sw-1">★</label>
              </div>
            </div>

            <div class="mb-8 flex items-center h-12 rounded-xl border border-[#9BB4F3] pl-4 pr-4">
              <span class="text-[#0B2B5B] font-semibold mr-4">Service Speed</span>
              <div class="rating ml-auto">
                <input id="ss-5" type="radio" name="service-speed" value="5"><label for="ss-5">★</label>
                <input id="ss-4" type="radio" name="service-speed" value="4"><label for="ss-4">★</label>
                <input id="ss-3" type="radio" name="service-speed" value="3"><label for="ss-3">★</label>
                <input id="ss-2" type="radio" name="service-speed" value="2"><label for="ss-2">★</label>
                <input id="ss-1" type="radio" name="service-speed" value="1"><label for="ss-1">★</label>
              </div>
            </div>
          </section>

          <!-- Reasons -->
          <section class="max-w-[760px]">
            <h2 class="text-[#2B6AC9] font-extrabold text-2xl md:text-[28px] mb-3">
              What are the main reasons for your rating?
            </h2>
            <input type="text"
                   placeholder="Mayad tabi an serbisyo na natanggap ko. Salamat"
                   class="w-full h-12 rounded-xl border border-[#9BB4F3] px-4 text-[#0B2B5B] placeholder-gray-500
                          focus:outline-none focus:ring-2 focus:ring-[#2B6AC9] focus:border-[#2B6AC9]"/>
          </section>

          <!-- Attach photo -->
          <section class="max-w-[760px] mt-10">
            <h2 class="text-[#2B6AC9] font-extrabold text-2xl md:text-[28px] mb-3">
              Attach a Photo (Optional)
            </h2>
            <img
              src="https://images.unsplash.com/photo-1603575449162-d49e6b5bcc0d?q=80&w=1200&auto=format&fit=crop"
              alt="Pipe trench photo"
              class="w-[520px] h-[140px] object-cover rounded-2xl shadow-sm"/>
          </section>

          <!-- Back button -->
          <div class="mt-12 flex justify-end">
            <a href="#"
               class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-[#0B2B5B] text-white font-semibold shadow
                      hover:brightness-110">
              Back
            </a>
          </div>
        </div>
      </main>
    </div>

    <!-- Footer bar -->
    <footer class="bg-[#0B2B5B] h-6"></footer>
  </div>
</body>
</html>
