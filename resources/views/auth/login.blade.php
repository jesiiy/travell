<!doctype html>
<html class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>body{font-family:var(--font-sans)}</style>
}</head>
<body class="h-full bg-gradient-to-br from-indigo-50 via-white to-purple-50">
<div class="min-h-full flex items-center justify-center py-12 px-4">
  <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="hidden md:flex flex-col justify-center bg-white/60 rounded-xl p-8 shadow">
      <div class="space-y-2">
        <div class="inline-flex items-center gap-2 text-indigo-700 font-semibold text-xl">
          <span class="h-8 w-8 rounded-lg bg-indigo-600 inline-flex items-center justify-center text-white">T</span>
          <span>Travel Assistant</span>
        </div>
        <p class="text-gray-600">Masuk untuk mengakses rekomendasi paket wisata, Virtual Assistant, dan integrasi chatbot.</p>
      </div>
      <ul class="mt-6 space-y-2 text-sm text-gray-700 list-disc list-inside">
        <li>Rekomendasi paket wisata sesuai preferensi</li>
        <li>Assistant teks natural untuk pencarian cepat</li>
        <li>Chatbot AI terintegrasi</li>
      </ul>
    </div>
    <div class="w-full space-y-8 bg-white shadow rounded-xl p-8">
      <h2 class="text-2xl font-semibold text-gray-900">Login</h2>
      <form method="post" action="/login" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div class="mt-1 text-sm text-red-600">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <div class="relative">
              <input id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 pr-10" type="password" name="password" required>
              <button type="button" onclick="togglePass()" class="absolute right-2 top-2.5 text-sm text-gray-500">Show</button>
            </div>
            @error('password')<div class="mt-1 text-sm text-red-600">{{ $message }}</div>@enderror
        </div>
        <div class="flex items-center justify-between">
            <label class="inline-flex items-center text-sm text-gray-700">
                <input class="rounded border-gray-300 mr-2" type="checkbox" name="remember"> Ingat saya
            </label>
            <a class="text-sm text-indigo-600 hover:text-indigo-700" href="#">Lupa password?</a>
        </div>
        <button type="submit" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Masuk</button>
      </form>
      <p class="text-center text-sm text-gray-600">Belum punya akun? <a class="text-indigo-600 hover:text-indigo-700" href="/register">Register</a></p>
    </div>
  </div>
 </div>
<script>
function togglePass(){
  const el=document.getElementById('password');
  el.type=el.type==='password'?'text':'password';
}
</script>
</body>
</html>
