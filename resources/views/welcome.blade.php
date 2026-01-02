<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WIFI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans">

    <header class="bg-gradient-to-r from-purple-700 to-indigo-800 py-20 text-center text-white">
        <h1 class="text-5xl font-extrabold mb-4">Nabil WIfi</h1>
        <p class="text-xl opacity-90">Internet secepat kilat.</p>
    </header>

    <section class="max-w-6xl mx-auto py-20 px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-purple-900">Pilih Paket WiFi Anda</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-purple-100 hover:scale-105 transition">
                <h3 class="text-xl font-bold mb-2">Nabil baik</h3>
                <p class="text-4xl font-black text-purple-600 mb-4">30 Mbps</p>
                <p class="text-slate-500 mb-6">Cocok untuk main.</p>
                <p class="text-2xl font-bold">Rp 250.000<span class="text-sm font-normal text-slate-400">/bulan</span></p>
            </div>
            <div class="bg-purple-600 p-8 rounded-2xl shadow-xl text-white transform scale-110 border-4 border-purple-300">
                <h3 class="text-xl font-bold mb-2 text-purple-200">Nabil Tampan</h3>
                <p class="text-4xl font-black mb-4">100 Mbps</p>
                <p class="opacity-80 mb-6">Mulai gacor.</p>
                <p class="text-2xl font-bold">Rp 450.000<span class="text-sm font-normal opacity-60">/bulan</span></p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-purple-100 hover:scale-105 transition">
                <h3 class="text-xl font-bold mb-2">Ultimate Nabil</h3>
                <p class="text-4xl font-black text-purple-600 mb-4">300 Mbps</p>
                <p class="text-slate-500 mb-6">Jessnolimit.</p>
                <p class="text-2xl font-bold">Rp 850.000<span class="text-sm font-normal text-slate-400">/bulan</span></p>
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="max-w-3xl mx-auto px-6 bg-slate-50 p-10 rounded-3xl shadow-sm border border-slate-200">
            <h2 class="text-3xl font-bold mb-8 text-center text-purple-900">Formulir Pendaftaran</h2>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('register.wifi') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                        <input type="text" name="full_name" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Nomor HP</label>
                        <input type="text" name="phone_number" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Alamat Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-purple-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Pilih Paket</label>
                    <select name="package_name" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-purple-500 outline-none">
                        <option value="Home Starter">Nabil baik (30 Mbps)</option>
                        <option value="Pro Gamer">Nabil Tampan (100 Mbps)</option>
                        <option value="Ultimate Biz">Ultimate Nabil (300 Mbps)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Alamat Rumah</label>
                    <textarea name="home_address" rows="3" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-purple-500 outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Deskripsi Tambahan (Opsional)</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-purple-500 outline-none"></textarea>
                </div>

                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 rounded-xl shadow-lg transition duration-300 shadow-purple-200">
                    Daftar Sekarang
                </button>
            </form>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-400 py-10 text-center">
        <p>&copy; 202 Nabil WiFi.</p>
    </footer>

</body>
</html>
