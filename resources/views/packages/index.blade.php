<!doctype html>
<html class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Packages</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="h-full bg-gray-50">
<div class="mx-auto max-w-7xl px-4 py-8 space-y-6">
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold text-gray-900">Manage Packages</h1>
    <a href="/dashboard/packages/create" class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Tambah Paket</a>
  </div>
  @if(session('status'))
    <div class="rounded-md bg-green-50 text-green-700 px-4 py-2">{{ session('status') }}</div>
  @endif
  <div class="bg-white shadow rounded-xl overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-700">Nama</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-700">Tujuan</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-700">Durasi</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-700">Harga</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-700">Rating</th>
          <th class="px-4 py-3 text-right text-xs font-medium text-gray-700">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        @foreach($packages as $p)
        <tr>
          <td class="px-4 py-3 text-sm text-gray-900">{{ $p->name }}</td>
          <td class="px-4 py-3 text-sm text-gray-700">{{ $p->destination }}</td>
          <td class="px-4 py-3 text-sm text-gray-700">{{ $p->duration_days }} hari</td>
          <td class="px-4 py-3 text-sm text-indigo-700 font-semibold">Rp {{ number_format($p->price,0,',','.') }}</td>
          <td class="px-4 py-3 text-sm text-gray-700">{{ $p->rating ?? '-' }}</td>
          <td class="px-4 py-3 text-sm text-right">
            <a href="/dashboard/packages/{{ $p->id }}/edit" class="rounded-md bg-gray-100 px-3 py-1 text-gray-800 hover:bg-gray-200">Edit</a>
            <form method="post" action="/dashboard/packages/{{ $p->id }}" class="inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700" onclick="return confirm('Hapus paket ini?')">Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div>
    {{ $packages->links() }}
  </div>
  <div>
    <a href="/dashboard" class="text-sm text-gray-700 hover:text-gray-900">← Kembali ke Dashboard</a>
  </div>
</div>
</body>
</html>

