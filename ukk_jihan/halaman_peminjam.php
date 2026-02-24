<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>web</title>
</head>
<body>
    <!--GoSport Rent-->
    <!---->
    <!--navbar-->
    <nav>
        <div class="container mx-auto flex items-center justify-between py-5">
            <a href="" class="w-32"><img src="img/logoukk-removebg-preview.png" /></a>
            <div class="space-x-6 font-semibold">
                <a class="hover:text-red-500" href="halaman_peminjam.php">beranda</a>
                <a class="hover:text-red-500" href="kategori.php">kategori</a>
                <a class="hover:text-red-500" href="">Ketentuan</a>
                <a class="hover:text-red-500" href="">Cara Pemesanan</a> 
                <a class="hover:text-red-500" href="">Log Aktivitas</a>
            </div>
            <botton class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl"><a href="logout.php">Logout</a></botton>
        </div>
    </nav>

    <!--hero section-->
   <section class="px-6 container mx-auto flex justif-between items-center my-6 space-x-6">
    <div class="w-3/6">
        <h4 class="text-xl font-bold">new feature</h4>
        <h3 class="text-5xl font-bold mb-5">Sewa Alat, Gas Olahraga!</h3>
        <p class="text-gray-500 mb-5">Lengkap • Praktis • Terjangkau</p>
      <botton class="bg-red-500 text-white px-4 py-2 rounded-3xl"> Create Account</botton>
    </div>
    <img class="w-3/6" src="img/boboiboy-removebg-preview.png" >
   </section>
   
    
    <!-- heading -->
   <section class="px-6 container mx-auto">
    <h2 class="text-3xl font-bold mb-4">Produk Pilihan Terbaik Saat ini </h2>
    <p class="text-gray-500 mb-6">Jasa penyewaan alat olahraga terbaik</p>
   </section>
<!-- Card Section -->
   <section class="px-4 py-4">
    <div class="flex gap-4 justify-center flex-wrap">
  
  <!-- Card 1 -->
  <div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0  transition-all duration-300 ease-out
  hover:-translate-y-1 hover:scale-[1.02]">
    <img class="w-32 mt-4" src="img/u-treadmill.jpg" alt="gambar">

    <div class="p-4 text-center py-4">
      <h2 class="text-lg font-bold text-gray-800">Treadmill- GRAY/ Android22 "Inch Screen"</h2>
      <p class="text-gray-600 mt-2">Rp.105.000/hari</p>

      <button
  onclick="window.location.href='diklik1_-t.php'"
  class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
  Detail
</button>

    </div>
  </div>

  <!-- Card 2 -->
  <div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0 transition-all duration-300 ease-out
  hover:-translate-y-1 hover:scale-[1.02]">
    <img class="w-32 mt-4" src="img/u-speda statis.jpg" alt="gambar">

    <div class="p-4 text-center my-4">
      <h2 class="text-lg font-bold text-gray-800">BFIT Platinum Bike SU139-43</h2></br>
      <p class="text-gray-600 mt-2">Rp.100.000/hari</p>

      <button
  onclick="window.location.href='diklik5-s.php'"
  class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
  Detail
</button>
    </div>
  </div>
  <!-- Card 3 -->
   
<div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0 transition-all duration-300 ease-out
  hover:-translate-y-1 hover:scale-[1.02]">
    <img class="w-32 mt-4" src="img/rowing.png" alt="gambar"></br></br>

    <div class="p-4 text-center my-4">
      <h2 class="text-lg font-bold text-gray-800"> Rowing- Hydrow origin rowing machine</h2></br>
      <p class="text-gray-600 mt-2">Rp.100.000/hari</p>

      <button
  onclick="window.location.href='diklik4.php'"
  class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
  Detail
</button>
    </div>
  </div>
    <!-- Card 4 -->
    <div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0 transition-all duration-300 ease-out
  hover:-translate-y-1 hover:scale-[1.02]">
    <img class="w-32 mt-4" src="img/treadmill2.png" alt="gambar">

    <div class="p-4 text-center my-4">
      <h2 class="text-lg font-bold text-gray-800">Treadmill- Proform Carbon TL</h2>
      <p class="text-gray-600 mt-2">Rp.100.000/hari</p></br>

      <button
  onclick="window.location.href='diklik2-t.php'"
  class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
  Detail
</button>
    </div>
  </div>
    <!-- Card 5 -->
      <div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0 transition-all duration-300 ease-out
  hover:-translate-y-1 hover:scale-[1.02]">
    <img class="w-32 mt-4" src="img/treadmill3.png" alt="gambar">

    <div class="p-4 text-center my-4">
      <h2 class="text-lg font-bold text-gray-800">Treadmill- WalkingPad A1 Pro</h2>
      <p class="text-gray-600 mt-2">Rp.100.000/hari</p></br>

      <button
  onclick="window.location.href='diklik3-t.php'"
  class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
  Detail
</button>
    </div>
  </div>
     <!-- Card 6 -->
      <div class="bg-[#BDE8F5] rounded-xl shadow-md flex flex-col items-center w-56 shrink-0 transition-all duration-300 ease-out
  hover:-translate-y-1 hover:scale-[1.02]">
    <img class="w-32 mt-4" src="img/u-speda statis.jpg" alt="gambar">

    <div class="p-4 text-center my-4">
      <h2 class="text-lg font-bold text-gray-800">BFIT Platinum Bike SU139-43</h2>
      <p class="text-gray-600 mt-2">Rp.35.000</p>

     <a href="diklik/diklik2.php"
  class="inline-block mt-3 bg-blue-500 text-white px-6 py-2 rounded-3xl w-[100px] text-center">
  Sewa
</a>
    </div>
  </div>
</div>
</section>

     <!--footer-->
     <section class="px-6 container mt-auto flex justify-between bg-top bg-no-repeat pb-10" style="background-image : url('img/logo.jpg') text-gray-500;">
        <div class="space-y-3">
            <img src="img/logoukk-removebg-preview.png" class="w-32"/>
            <p class="mt-5 text-gray-500">halo@jinan.com<br/> (083843774210)</p>
        </div>
        <div>
            <h4 class="font-bold text-xl mb-4">Informasi</h4>
            <ul>
                <li><a href="">Cara Memesan</a></li>
                <li><a href="">Cara Pengembalian</a></li>
                <li><a href="">About Us</a></li>
                <li><a href="">History</a></li> 
            </ul>
       </div>      
        <div>
            <h4 class="font-bold text-xl mb-4">Tentang</h4>
            <ul>
                <li><a href="">Support Center</a></li>
                <li><a href="">Customer Support</a></li>
                <li><a href="">About Us</a></li>
                <li><a href="">History</a></li> 
            </ul>
       </div>
         <div>
            <h4 class="font-bold text-xl mb-4">Company</h4>
            <ul>
                <li><a href="">Support Center</a></li>
                <li><a href="">Customer Support</a></li>
                <li><a href="">About Us</a></li>
                <li><a href="">History</a></li> 
            </ul>
       </div>
         
     </section>

   
</body>
</html>