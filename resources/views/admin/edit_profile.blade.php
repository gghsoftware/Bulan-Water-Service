<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Bulan Water District Profile</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Icons & Font -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>

  <style>
    body { font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
  </style>
</head>
<body class="bg-white">
  <!-- Full viewport app container -->
  <div class="w-screen h-screen bg-white flex flex-col">

    <!-- Header -->
  @include('admin.topbar')

    <!-- Content grid fills the rest of the screen -->
    <div class="grid grid-cols-[18rem,1fr] min-h-0">
    @include('admin.sidebar', ['active' => 'service_requests'])


      <!-- Main content (scrolls if long) -->
      <main class="overflow-auto p-10 bg-white">
        <div class="flex flex-col items-center">
          <img src="https://storage.googleapis.com/a1aa/image/df5117a9-192e-4e22-cb29-6c0a88094a2a.jpg"
               alt="User profile icon" class="w-24 h-24 rounded-full mb-4"/>
          <h2 class="text-[#072146] font-extrabold text-4xl mb-4 select-none">Juana Dela Cruz</h2>
          <button class="bg-[#072146] text-white px-6 py-2 rounded-full flex items-center gap-2 shadow-md hover:bg-[#0a2a5a] transition-colors mb-10">
            <i class="fas fa-pen"></i><span class="font-semibold text-lg">Edit</span>
          </button>

          <section class="w-full max-w-5xl grid grid-cols-1 sm:grid-cols-2 gap-y-8 gap-x-20">
            <div>
              <h3 class="text-black font-bold text-xl mb-6 select-none">User Details</h3>
              <div class="mb-6">
                <p class="font-semibold text-black mb-1 select-none">Full Name</p>
                <p class="text-gray-500 select-text">Juana G. Dela Cruz</p>
              </div>
              <div>
                <p class="font-semibold text-black mb-1 select-none">Email address</p>
                <a class="text-gray-600 underline break-words" href="mailto:juanadelacruz@gmail.com">juanadelacruz@gmail.com</a>
              </div>
            </div>

            <div>
              <div class="mb-6">
                <p class="font-semibold text-black mb-1 select-none">Phone Number</p>
                <p class="text-gray-500 select-text">09127281096</p>
              </div>
              <div>
                <p class="font-semibold text-black mb-1 select-none">Address</p>
                <p class="text-gray-500 select-text">Purok 4, Zone 7, Bulan, Sorsogon</p>
              </div>
            </div>
          </section>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
