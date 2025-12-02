<!doctype html>
<html class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Paket</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="h-full bg-gray-50">
<div class="mx-auto max-w-3xl px-4 py-8 space-y-6">
  <h1 class="text-2xl font-semibold text-gray-900">Edit Paket</h1>
  <form method="post" action="/dashboard/packages/{{ $package->id }}" class="bg-white shadow rounded-xl p-6 space-y-4">
    @csrf
    @method('PUT')
    <div>
      <label class="block text-sm font-medium text-gray-700">Nama</label>
      <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="text" name="name" value="{{ $package->name }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Tujuan</label>
      <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="text" name="destination" value="{{ $package->destination }}" required>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Harga</label>
        <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="number" name="price" min="0" value="{{ $package->price }}" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Durasi (hari)</label>
        <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="number" name="duration_days" min="1" value="{{ $package->duration_days }}" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Rating</label>
        <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="number" step="0.1" name="rating" min="0" max="5" value="{{ $package->rating }}">
      </div>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Tags (comma)</label>
      <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="text" name="tags" value="{{ $package->tags ? implode(',', $package->tags) : '' }}" placeholder="pantai,kuliner">
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
      <textarea class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" name="description" rows="4">{{ $package->description }}</textarea>
    </div>
    <div class="flex items-center gap-3">
      <button type="submit" class="inline-flex rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Simpan</button>
      <a href="/dashboard/packages" class="text-sm text-gray-700 hover:text-gray-900">Batal</a>
    </div>
  </form>
</div>
</body>
</html>

