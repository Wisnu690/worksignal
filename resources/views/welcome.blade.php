<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WorkSignal</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50">

  
  <nav class="bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      
      <div class="flex items-center space-x-2">
        <div class="bg-white rounded-full p-1">
          

        </div>
        <span class="font-semibold text-lg">WorkSignal</span>
      </div>

      
      <div class="hidden md:flex items-center space-x-6 text-sm">
        <a href="#" class="hover:underline">Beranda</a>
        <a href="#" class="hover:underline">Lowongan</a>
        <a href="#" class="hover:underline">Tentang</a>
        <a href="#" class="hover:underline">Kontak</a>
      </div>

      
      <div class="flex items-center space-x-3 text-sm">
        @auth
          <a href="{{ url('/dashboard') }}" class="bg-white text-blue-600 px-4 py-1.5 rounded-md font-medium hover:bg-blue-50 transition">
            Dashboard
          </a>
        @else
          <a href="{{ route('login') }}" class="hover:underline">Login</a>
          <a href="{{ route('register') }}" class="bg-white text-blue-600 px-4 py-1.5 rounded-md font-medium hover:bg-blue-50 transition">
            Daftar
          </a>
        @endauth
      </div>
    </div>
  </nav>

  
  <section class="max-w-7xl mx-auto px-6 py-16 flex flex-col md:flex-row items-center justify-between">
    
    <div class="md:w-1/2 space-y-4 text-center md:text-left">
      <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
        Dapatkan Sinyal Kerja Terbaru Langsung ke Kamu!
      </h1>
      <p class="text-gray-700 text-sm md:text-base">
        WorkSignal bantu kamu temukan pekerjaan cepat, mudah, dan sesuai passion.
      </p>
      <div class="flex flex-col sm:flex-row gap-3 justify-center md:justify-start pt-2">
        @auth
          <a href="{{ url('/dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md font-medium text-sm transition">
            Ke Dashboard
          </a>
        @else
          <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md font-medium text-sm transition">
            Temukan Pekerjaan
          </a>
          <a href="{{ route('register') }}" class="bg-blue-200 hover:bg-blue-300 text-blue-800 px-5 py-2 rounded-md font-medium text-sm transition">
            Pasang Lowongan
          </a>
        @endauth
      </div>
    </div>

   
    <div class="md:w-1/2 mt-10 md:mt-0 flex justify-center">
      
    </div>
  </section>

 
  <footer class="bg-blue-600 text-white mt-10">
    <div class="max-w-7xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-8 text-sm">
      
     
      <div>
        <div class="flex items-center space-x-2 mb-2">
          <div class="bg-white rounded-full p-1">
            
          </div>
          <span class="font-semibold text-lg">WorkSignal</span>
        </div>
        <p class="text-blue-100 text-sm">
          Sinyal kariermu dimulai di sini.<br>
          Temukan peluang kerja dengan cepat dan mudah.
        </p>
      </div>

      
      <div>
        <h3 class="font-semibold mb-2">Quick Links</h3>
        <ul class="space-y-1">
          <li><a href="#" class="hover:underline">Beranda</a></li>
          <li><a href="#" class="hover:underline">Lowongan</a></li>
          <li><a href="#" class="hover:underline">Tentang</a></li>
          <li><a href="#" class="hover:underline">Kontak</a></li>
        </ul>
      </div>

      
      <div>
        <h3 class="font-semibold mb-2">Kontak</h3>
        <ul class="space-y-1">
          <li>📧 Email: <a href="mailto:support@worksignal.id" class="font-medium hover:underline">support@worksignal.id</a></li>
          <li>📍 Alamat: Politeknik Negeri Bali</li>
          <li>🔗 <a href="#" class="hover:underline">Instagram</a> | <a href="#" class="hover:underline">LinkedIn</a> | <a href="#" class="hover:underline">Facebook</a></li>
        </ul>
      </div>
    </div>

    <div class="text-center text-blue-100 text-xs border-t border-blue-500 py-3">
      © {{ date('Y') }} WorkSignal. All rights reserved.
    </div>
  </footer>

</body>
</html>
