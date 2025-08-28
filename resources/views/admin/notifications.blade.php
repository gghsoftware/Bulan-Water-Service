<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>
   Bulan Water District Notifications
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
  <style>
   body {
      font-family: 'Inter', sans-serif;
    }
  </style>
 </head>
 <body class="bg-white min-h-screen flex flex-col">
  <div class="flex flex-1 max-w-full mx-auto w-full border border-transparent min-h-screen">
   <!-- Sidebar -->
   <aside class="bg-[#2563EB] w-[280px] flex flex-col min-h-screen">
    <div class="flex items-center gap-2 px-4 py-3 border-b border-[#1E40AF]">
     <img alt="Bulan Water District circular logo with blue, yellow, and white colors" class="w-10 h-10" height="40" src="https://storage.googleapis.com/a1aa/image/a026bb05-7db6-4569-e86e-fca5b322f089.jpg" width="40"/>
     <h1 class="text-white font-extrabold text-lg select-none">
      Bulan Water District
     </h1>
    </div>
    <nav class="flex flex-col mt-4 space-y-4 px-4">
     <a class="flex items-center gap-3 text-white text-base font-normal select-none" href="#">
      <i class="fas fa-clock text-lg">
      </i>
      Dashboard
     </a>
     <a class="flex items-center gap-3 text-white text-base font-normal select-none" href="#">
      <i class="fas fa-bullhorn text-lg">
      </i>
      Create Announcement
     </a>
     <a class="flex items-center gap-3 text-white text-base font-normal select-none" href="#">
      <i class="fas fa-user-cog text-lg">
      </i>
      Manage Accounts
     </a>
     <a class="flex items-center gap-3 text-white text-base font-normal select-none" href="#">
      <i class="fas fa-user-friends text-lg">
      </i>
      Service Workers
     </a>
     <a class="flex items-center gap-3 text-white text-base font-normal select-none" href="#">
      <i class="fas fa-tint text-lg">
      </i>
      Service Requests
     </a>
     <a class="flex items-center gap-3 text-white text-base font-normal select-none" href="#">
      <i class="fas fa-undo-alt text-lg">
      </i>
      Logout
      <i class="fas fa-angle-double-right ml-auto">
      </i>
     </a>
    </nav>
   </aside>
   <!-- Main content -->
   <main class="flex-1 flex flex-col bg-white min-h-screen">
    <!-- Top bar -->
    <header class="bg-[#0C2340] flex justify-between items-center px-6 h-16">
     <div>
     </div>
     <div class="flex items-center gap-6">
      <button aria-label="Notifications" class="text-[#7EA3E0] text-2xl">
       <i class="fas fa-bell">
       </i>
      </button>
      <div class="w-12 h-12 rounded-full bg-[#7EA3E0] flex items-center justify-center">
       <i class="fas fa-user text-[#0C2340] text-xl">
       </i>
      </div>
     </div>
    </header>
    <!-- Content area -->
    <section class="flex-1 p-8 max-w-full mx-auto">
     <h2 class="text-[#0C2340] font-extrabold text-4xl mb-8 select-none">
      Notifications
     </h2>
     <div class="flex flex-col gap-6 max-w-4xl mx-auto">
      <div class="flex items-center justify-between border border-[#0C2340]/30 rounded-md p-4 cursor-pointer select-none">
       <div class="flex items-center gap-4">
        <div aria-hidden="true" class="w-12 h-12 rounded-full bg-[#2E7D32] flex items-center justify-center text-white text-2xl">
         <i class="fas fa-check">
         </i>
        </div>
        <p class="text-[#0C2340] font-semibold text-lg">
         You have new service Request
        </p>
       </div>
       <div class="flex items-center gap-2 text-[#0C2340]/60 font-semibold text-lg">
        <span>
         2m
        </span>
        <i class="fas fa-chevron-right">
        </i>
       </div>
      </div>
      <div class="flex items-center justify-between border border-[#0C2340]/30 rounded-md p-4 cursor-pointer select-none bg-[#FAF5F5]">
       <div class="flex items-center gap-4">
        <div aria-hidden="true" class="w-12 h-12 rounded-md border border-[#D9B84C] flex items-center justify-center text-[#D9B84C] text-2xl">
         <i class="fas fa-clipboard-check">
         </i>
        </div>
        <p class="text-[#0C2340] font-semibold text-lg">
         A resident submitted a feedback
        </p>
       </div>
       <div class="flex items-center gap-2 text-[#0C2340]/60 font-semibold text-lg">
        <span>
         5m
        </span>
        <i class="fas fa-chevron-right">
        </i>
       </div>
      </div>
     </div>
    </section>
   </main>
  </div>
 </body>
</html>