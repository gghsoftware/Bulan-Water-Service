<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Bulan Water District Dashboard</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Icons & Font -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
  </style>
</head>
<body class="min-h-screen bg-white">
  <!-- Skip link -->
  <a href="#main-content"
     class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 bg-white text-[#0B2B5B] px-4 py-2 rounded">
    Skip to main content
  </a>

  <!-- Page container (full width & height) -->
  <div class="w-full min-h-screen grid grid-rows-[auto,1fr,auto]">
@include('admin.topbar')

    <!-- Content area -->
    <div class="grid grid-cols-[18rem,1fr] min-h-0">
 @include('admin.sidebar', ['active' => 'service_requests'])


      <!-- Main -->
      <main id="main-content" class="p-8 overflow-auto">
        <h2 class="text-[#0B2B5B] font-extrabold text-3xl mb-6">Dashboard</h2>

        <!-- Stats -->
        <section aria-labelledby="stats-title" class="mb-8">
          <h3 id="stats-title" class="sr-only">Key statistics</h3>
          <dl class="flex flex-wrap gap-6">
            <div class="flex w-full max-w-[320px] items-center justify-between rounded-lg border border-[#0B2B5B] bg-[#D9E6FF] px-6 py-3">
              <div class="flex items-center gap-3 text-[#5B7FC9]">
                <i class="fas fa-clipboard-list text-2xl" aria-hidden="true"></i>
                <dt class="text-sm font-normal">Total Service Requests</dt>
              </div>
              <dd class="text-lg font-semibold">4</dd>
            </div>

            <div class="flex w-full max-w-[320px] items-center justify-between rounded-lg border border-[#0B2B5B] bg-[#FFE9B8] px-6 py-3">
              <div class="flex items-center gap-3 text-[#F7B94E]">
                <i class="fas fa-stopwatch text-2xl" aria-hidden="true"></i>
                <dt class="text-sm font-normal">Pending Service Requests</dt>
              </div>
              <dd class="text-lg font-semibold">4</dd>
            </div>
          </dl>
        </section>

        <!-- Charts -->
        <section aria-labelledby="charts-title" class="grid grid-cols-1 gap-8 sm:grid-cols-2">
          <h3 id="charts-title" class="sr-only">Charts</h3>

          <figure>
            <img
              src="https://storage.googleapis.com/a1aa/image/e8d7a52d-90b2-434e-2aee-98aa0c011cad.jpg"
              alt="Bar chart: customer satisfaction (five blue bars of varying height)"
              class="rounded-lg w-full h-auto" />
            <figcaption class="mt-2 text-[#0B2B5B] font-semibold">Customer Satisfaction</figcaption>
          </figure>

          <figure>
            <img
              src="https://storage.googleapis.com/a1aa/image/ecbefdae-0f58-44f6-1a66-936c8628d458.jpg"
              alt="Bar chart: type of services, multiple blue bars"
              class="rounded-lg w-full h-auto" />
            <figcaption class="mt-2 text-[#0B2B5B] font-semibold">Type of Services</figcaption>
          </figure>

          <figure>
            <img
              src="https://storage.googleapis.com/a1aa/image/24b0831c-96b2-4b7b-54c2-d41b40489378.jpg"
              alt="Pie chart: urgency of services"
              class="rounded-lg w-full h-auto" />
            <figcaption class="mt-2 text-[#0B2B5B] font-semibold">Urgency of Services</figcaption>
          </figure>

          <figure>
            <img
              src="https://storage.googleapis.com/a1aa/image/6901af02-a213-4da1-8e49-93746c5bf0b3.jpg"
              alt="Line chart: service requests per month"
              class="rounded-lg w-full h-auto" />
            <figcaption class="mt-2 text-[#0B2B5B] font-semibold">Service Requests per Month</figcaption>
          </figure>
        </section>
      </main>
    </div>

    <!-- Footer -->
    <footer class="bg-[#0B2B5B] h-6"></footer>
  </div>
</body>
</html>
