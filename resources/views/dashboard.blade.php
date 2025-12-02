<!doctype html>
<html class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>body{font-family:var(--font-sans)}</style>
</head>
<body class="h-full bg-gray-50">
<div class="min-h-full">
  <header class="bg-gradient-to-r from-indigo-600 via-indigo-500 to-purple-500">
    <div class="mx-auto max-w-7xl px-4 py-6 flex items-center justify-between">
      <div class="inline-flex items-center gap-3 text-white">
        <span class="h-9 w-9 rounded-lg bg-white/20 ring-1 ring-white/30 inline-flex items-center justify-center">T</span>
        <div>
          <div class="text-lg font-semibold">Travel Dashboard</div>
          <div class="text-xs opacity-80">Asisten & Rekomendasi Paket Wisata</div>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <a href="/dashboard/packages" class="rounded-md bg-white/20 text-white px-3 py-2 text-sm hover:bg-white/25">Manage Packages</a>
        <span class="hidden md:inline text-white text-sm opacity-90">{{ auth()->user()->name }}</span>
        <form method="post" action="/logout">
          @csrf
          <button type="submit" class="rounded-md bg-white px-3 py-2 text-sm text-indigo-700 hover:bg-indigo-100">Logout</button>
        </form>
      </div>
    </div>
  </header>
  <section class="bg-gradient-to-r from-indigo-50 to-purple-50">
    <div class="mx-auto max-w-7xl px-4 py-8">
      <div class="rounded-2xl bg-white shadow-lg ring-1 ring-black/5 p-6 md:p-8 flex flex-col md:flex-row items-center md:items-start gap-6">
        <div class="flex-1">
          <div class="text-2xl md:text-3xl font-semibold text-gray-900">Selamat datang, {{ auth()->user()->name }}.</div>
          <p class="mt-2 text-gray-600">Kelola paket, cari rekomendasi berdasarkan preferensi, dan gunakan Virtual Assistant untuk pencarian cepat.</p>
        </div>
        <div class="flex gap-3">
          <a href="#recommend" class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Cari Rekomendasi</a>
          <a href="/dashboard/packages/create" class="rounded-md bg-gray-900 px-4 py-2 text-white hover:bg-gray-800">Tambah Paket</a>
        </div>
      </div>
    </div>
  </section>
  <main class="mx-auto max-w-7xl px-4 py-8 space-y-8">
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white shadow rounded-xl p-6">
        <div class="flex items-center gap-3">
          <div class="h-10 w-10 rounded-lg bg-indigo-100 text-indigo-700 inline-flex items-center justify-center">◆</div>
          <div>
            <div class="text-sm text-gray-600">Total Paket</div>
            <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $stats['packages'] }}</div>
          </div>
        </div>
      </div>
      <div class="bg-white shadow rounded-xl p-6">
        <div class="flex items-center gap-3">
          <div class="h-10 w-10 rounded-lg bg-purple-100 text-purple-700 inline-flex items-center justify-center">★</div>
          <div>
            <div class="text-sm text-gray-600">Rata-rata Rating</div>
            <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $stats['avg_rating'] }}</div>
          </div>
        </div>
      </div>
      <div class="bg-white shadow rounded-xl p-6">
        <div class="flex items-center gap-3">
          <div class="h-10 w-10 rounded-lg bg-emerald-100 text-emerald-700 inline-flex items-center justify-center">Rp</div>
          <div>
            <div class="text-sm text-gray-600">Rata-rata Harga</div>
            <div class="mt-1 text-3xl font-semibold text-gray-900">Rp {{ number_format($stats['avg_price'],0,',','.') }}</div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-white shadow rounded-xl p-6">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-900">Paket Unggulan</h2>
        <a href="/dashboard/packages" class="text-sm text-indigo-600 hover:text-indigo-700">Kelola Paket</a>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($featured as $p)
        <div class="rounded-lg border border-gray-200 overflow-hidden">
          <div class="h-20 bg-gradient-to-r from-indigo-200 to-purple-200 flex items-center justify-between px-4">
            <div class="text-sm text-indigo-900">{{ $p->destination }}</div>
            <div class="text-xs text-indigo-900">Durasi {{ $p->duration_days }}h</div>
          </div>
          <div class="p-4">
            <div class="font-semibold text-gray-900">{{ $p->name }}</div>
            <div class="mt-2 text-sm text-gray-700">Rating {{ $p->rating }}</div>
            <div class="mt-2 text-indigo-700 font-semibold">Rp {{ number_format($p->price,0,',','.') }}</div>
          @if($p->tags)
          <div class="mt-3 flex flex-wrap gap-2">
            @foreach($p->tags as $t)
              <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-1 text-xs text-indigo-700">{{ $t }}</span>
            @endforeach
          </div>
          @endif
          </div>
        </div>
        @endforeach
      </div>
      @if($featured->isEmpty())
      <div class="mt-6 text-sm text-gray-600">Belum ada paket. <a class="text-indigo-600 hover:text-indigo-700" href="/dashboard/packages/create">Tambah paket pertama</a>.</div>
      @endif
    </section>

    <section id="recommend" class="bg-white shadow rounded-xl p-6">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-900">Cari Rekomendasi</h2>
        <button type="button" class="rounded-md bg-gray-100 px-3 py-2 text-sm text-gray-700 hover:bg-gray-200" onclick="resetFilters()">Reset</button>
      </div>
      <form onsubmit="return searchRecommendations(event)" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Tujuan</label>
          <input id="dest" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="text" placeholder="Bali">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Budget Min</label>
          <input id="bmin" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="number" placeholder="3000000">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Budget Max</label>
          <input id="bmax" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="number" placeholder="6000000">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Durasi (hari)</label>
          <input id="dur" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="number" placeholder="4">
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700">Tags (comma)</label>
          <input id="tags" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="text" placeholder="pantai,kuliner">
        </div>
        <div class="md:col-span-2">
          <button type="submit" class="inline-flex rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Cari</button>
        </div>
      </form>
      <div id="rec-results" class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
    </section>

    

    <section class="bg-white shadow rounded-xl p-6">
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Chatbot AI</h2>
      <form onsubmit="return sendChat(event)" class="space-y-4">
        <textarea id="chat-message" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Tanyakan apa saja, contoh: Apa rekomendasi tempat wisata keluarga di Bali?"></textarea>
        <div class="flex items-center gap-3">
          <button type="submit" class="inline-flex rounded-md bg-purple-600 px-4 py-2 text-white hover:bg-purple-700">Kirim ke AI</button>
          <span id="chat-status" class="text-sm text-gray-600"></span>
        </div>
      </form>
      <div id="chat-result" class="mt-4 bg-gray-50 p-4 rounded-md text-gray-900 whitespace-pre-line"></div>
    </section>
  </main>
</div>
<script>
function resetFilters(){
  document.getElementById('dest').value='';
  document.getElementById('bmin').value='';
  document.getElementById('bmax').value='';
  document.getElementById('dur').value='';
  document.getElementById('tags').value='';
  document.getElementById('rec-results').innerHTML='';
}
async function searchRecommendations(e){
  e.preventDefault();
  const params=new URLSearchParams();
  const dest=document.getElementById('dest').value.trim();
  const bmin=document.getElementById('bmin').value.trim();
  const bmax=document.getElementById('bmax').value.trim();
  const dur=document.getElementById('dur').value.trim();
  const tags=document.getElementById('tags').value.trim();
  if(dest) params.set('destination',dest);
  if(bmin) params.set('budget_min',bmin);
  if(bmax) params.set('budget_max',bmax);
  if(dur) params.set('duration_days',dur);
  if(tags) params.set('tags',tags);
  const res=await fetch('/api/recommendations?'+params.toString());
  const json=await res.json();
  const cont=document.getElementById('rec-results');
  cont.innerHTML='';
  if(json.data&&json.data.length){
    json.data.forEach(p=>{
      const el=document.createElement('div');
      el.className='rounded-lg border border-gray-200 p-4';
      el.innerHTML=`<div class="text-sm text-gray-500">${p.destination}</div>
        <div class="mt-1 font-semibold text-gray-900">${p.name}</div>
        <div class="mt-2 text-sm text-gray-700">Durasi ${p.duration_days} hari</div>
        <div class="mt-2 text-sm text-gray-700">Rating ${p.rating||'-'}</div>
        <div class="mt-2 text-indigo-700 font-semibold">Rp ${new Intl.NumberFormat('id-ID').format(parseInt(p.price))}</div>
        ${Array.isArray(p.tags)?'<div class="mt-2 flex flex-wrap gap-2">'+p.tags.map(t=>`<span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-1 text-xs text-indigo-700">${t}</span>`).join('')+'</div>':''}
        <div class="mt-2 text-xs text-gray-500">Score ${p.score}</div>`;
      cont.appendChild(el);
    });
  } else {
    cont.innerHTML='<div class="text-sm text-gray-600">Tidak ada hasil.</div>';
  }
  return false;
}
// Assistant UI dihapus

async function sendChat(e){
  e.preventDefault();
  const msg=document.getElementById('chat-message').value.trim();
  if(!msg){
    document.getElementById('chat-status').textContent='Isi pertanyaan terlebih dahulu';
    return false;
  }
  const token=document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  document.getElementById('chat-status').textContent='Mengirim...';
  const res=await fetch('/api/chat',{
    method:'POST',
    headers:{'X-CSRF-TOKEN':token,'Accept':'application/json','Content-Type':'application/json'},
    body:JSON.stringify({message:msg})
  });
  const json=await res.json();
  if(json.status==='ok'){
    document.getElementById('chat-result').textContent=json.reply || '(kosong)';
    document.getElementById('chat-status').textContent='';
  }else{
    document.getElementById('chat-result').textContent='Error: '+(json.message||'gagal');
    document.getElementById('chat-status').textContent='';
  }
  return false;
}
</script>
</body>
</html>
