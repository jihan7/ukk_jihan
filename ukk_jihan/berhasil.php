<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
  <!--berhasil-->
 <section class="px-6 container mx-auto flex justify-between items-center my-6 flex-col">
    <div class="container mx-auto my-10 px-6 bg-[#BDE8F5] text-[#0F2854] rounded-2xl p-8 inline text-center">
        <h1 class="text-2xl font-bold ">Pemesanan Berhasil!</h1><br>
        <button><a href="halaman_peminjam .php" class="border border-[#0F2854] px-4 py-2 rounded-lg">Kembali ke beranda</a></button>
    </div>
 </section>
 <!--pesan-->
 <section class="px-4 py-4"> 
    <div class="container mx-auto border-t border-gray-300 my-6 text-center">
        <h1 class="text-2xl font-bold py-4">Pesan Yang Lain</h1><br>
    <div class="flex gap-4 justify-center flex-wrap">

    <!-- Card 1 -->
    <div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0
      transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.02]">

      <img class="w-32 mt-4" src="img/treadmill2.png" alt="gambar">

      <div class="p-4 text-center">
        <h2 class="text-lg font-bold text-gray-800">
          Treadmill- ProForm Carbon TL.
        </h2>
        <p class="text-gray-600 mt-2">Rp.105.000/hari</p>

        <button
          onclick="window.location.href='diklik1.php'"
          class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
          Detail
        </button>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0
      transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.02]">

      <img class="w-50 mt-4" src="img/rowing.png" alt="gambar">

      <div class="p-4 text-center">
        <h2 class="text-lg font-bold text-gray-800">
          Hydrow Origin Rowing Machine
        </h2>
        <p class="text-gray-600 mt-2">Rp.150.000/hari</p>

        <button
          onclick="window.location.href='diklik4.php'"
          class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
          Detail
        </button>
    </div>
    </div>
    <!-- Card 3 -->
     <div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0
      transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.02]">

      <img class="w-50 mt-4" src="img/rowing.png" alt="gambar">

      <div class="p-4 text-center">
        <h2 class="text-lg font-bold text-gray-800">
          Hydrow Origin Rowing Machine
        </h2>
        <p class="text-gray-600 mt-2">Rp.150.000/hari</p>

        <button
          onclick="window.location.href='diklik1.php'"
          class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
          Detail
        </button>
    </div>
    </div>
    </div>
    </div>
 </section>
 
</body>
</html>