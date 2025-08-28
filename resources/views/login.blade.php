<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Page</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style>body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }</style>
</head>
<body class="min-h-screen grid place-items-center bg-[#b3c9ff] overflow-hidden">

  <div aria-hidden="true" class="absolute inset-0 -z-10 bg-center bg-cover opacity-50"
       style="background-image:url('https://storage.googleapis.com/a1aa/image/93b9ae4b-e8ee-4239-c2b5-dfa51ae737b9.jpg')">
  </div>
  <div class="absolute inset-0 -z-10 bg-white/10"></div>

  <main class="w-full max-w-md px-6">
    <section aria-labelledby="login-title" class="relative z-10 flex flex-col items-center">
      <img src="https://storage.googleapis.com/a1aa/image/39001ea1-193a-4c2c-a1b7052e8f02.jpg"
           alt="Bulan Water District logo" class="mb-6 h-24 w-24" />

      <h1 id="login-title" class="mb-6 text-2xl font-semibold text-slate-900">Log in</h1>

      <form action="{{ route('login') }}" method="post" class="w-full space-y-5" novalidate>
        @csrf

        <!-- User ID is 6 chars; adjust minlength/maxlength/pattern as needed -->
        <div>
          <label for="public_id" class="sr-only">User ID</label>
          <input
            id="public_id"
            name="public_id"
            type="text"
            inputmode="text"
            autocomplete="username"
            autocapitalize="off"
            spellcheck="false"
            minlength="6"
            maxlength="6"
            pattern="[A-Za-z0-9]{6}"
            required
            value="{{ old('public_id') }}"
            placeholder="Your User ID"
            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                   placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
          @error('public_id')
            <p class="mt-2 text-sm text-red-600" aria-live="polite">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password" class="sr-only">Password</label>
          <input
            id="password"
            name="password"
            type="password"
            autocomplete="current-password"
            minlength="8"
            required
            placeholder="Password"
            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                   placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
          @error('password')
            <p class="mt-2 text-sm text-red-600" aria-live="polite">{{ $message }}</p>
          @enderror
        </div>

        <button
          type="submit"
          class="block w-48 mx-auto py-3 rounded-xl bg-[#1e2f7a] text-white text-lg font-semibold
                 hover:bg-[#1a286b] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
          Log in
        </button>

        @if ($errors->any() && !$errors->has('public_id') && !$errors->has('password'))
          <p class="mt-3 text-center text-sm text-red-600" aria-live="polite">
            User ID or password is incorrect.
          </p>
        @endif
      </form>
    </section>
  </main>
</body>
</html>
