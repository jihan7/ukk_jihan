<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Kategori</title>
</head>
<body class="bg-[#BDE8F5]">
     <!--navbar-->
    <nav>
        <div class="container mx-auto flex items-center justify-between py-0">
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
    <!--kategori-->
    <section>
       
        <div class="flex justify-center space-x-4 mb-6">
            <a href="#Treadmill" class="bg-[#62c4e2] text-[#0F2854] px-4 py-2 rounded-3xl hover:bg-[#4988C4] hover:text-white transition duration-300">Treadmill</a>
            <a href="#Sepeda Statis" class="bg-[#62c4e2] text-[#0F2854] px-4 py-2 rounded-3xl hover:bg-[#4988C4] hover:text-white transition duration-300">Sepeda Statis</a>
            <a href="#Rowing" class="bg-[#62c4e2] text-[#0F2854] px-4 py-2 rounded-3xl hover:bg-[#4988C4] hover:text-white transition duration-300">Rowing</a>
            <a href="#Matras Yoga" class="bg-[#62c4e2] text-[#0F2854] px-4 py-2 rounded-3xl hover:bg-[#4988C4] hover:text-white transition duration-300">Matras Yoga</a>
            <a href="#Game Sport" class="bg-[#62c4e2] text-[#0F2854] px-4 py-2 rounded-3xl hover:bg-[#4988C4] hover:text-white transition duration-300">Game Sport</a>
    </section> 
    <!--treadmill-->
    <section>
        <h1 class="text-3xl font-bold mb-4 text-center mt-6 border border-collapse py-3 px-2">Treadmill</h1>
        <div id="Treadmill" class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- Kartu Produk 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/treadmill3.png" alt="Treadmill 1" class="w-auto h-48 py-2 px-2 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">WalkingPad A1 Pro</h3>
                        <p class="text-gray-600 mb-4">Treadmill elektrik dengan berbagai fitur canggih untuk latihan optimal di rumah.</p>
                        <a href="diklik3.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
                </div>
                <!-- Kartu Produk 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/treadmill2.png" alt="Treadmill 2" class="w-auto h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Treadmill</h3>
                        <p class="text-gray-600 mb-4"></p>
                        <a href="diklik1.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
                </div>
                <!-- Kartu Produk 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/u-treadmill.jpg" alt="Treadmill 3" class="w-auto h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Treadmill </h3>
                        <p class="text-gray-600 mb-4">.</p>
                        <a href="diklik1.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
    </section>

    <!--sepeda statis-->
    <section>
        <h1 class="text-3xl font-bold mb-4 text-center mt-6 border border-collapse py-3 px-2">Sepeda Statis</h1>
        <div id="Sepeda Statis" class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- Kartu Produk 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/u-speda statis.jpg" alt="Treadmill 1" class="w-auto h-48 py-2 px-2 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Sepeda Statis-bfit platinum bike SU139-43</h3>
                        <p class="text-gray-600 mb-4">Sepeda statis dengan fitur canggih untuk pelatihan efektif di rumah.</p>
                        <a href="diklik5-s.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
                </div>
                <!-- Kartu Produk 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/treadmill2.png" alt="Treadmill 2" class="w-auto h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">#</h3>
                        <p class="text-gray-600 mb-4">#</p>
                        <a href="diklik1.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
                </div>
                <!-- Kartu Produk 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/u-treadmill.jpg" alt="Treadmill 3" class="w-auto h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Treadmill </h3>
                        <p class="text-gray-600 mb-4">.</p>
                        <a href="diklik1.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
    </section>
 <!--Rowing-->
    <section>
        <h1 class="text-3xl font-bold mb-4 text-center mt-6 border border-collapse py-3 px-2">Rowing</h1>
        <div id="Sepeda Statis" class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- Kartu Produk 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/rowing.png" alt="Treadmill 1" class="w-auto h-48 py-2 px-2 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Rowing Machine Hydrow</h3>
                        <p class="text-gray-600 mb-4">Rowing machine dengan layar interaktif dan pelatihan virtual.</p>
                        <a href="diklik4-r.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
                </div>
                <!-- Kartu Produk 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/treadmill2.png" alt="Treadmill 2" class="w-auto h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Treadmill</h3>
                        <p class="text-gray-600 mb-4"></p>
                        <a href="diklik1.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
                </div>
                <!-- Kartu Produk 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/u-treadmill.jpg" alt="Treadmill 3" class="w-auto h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Treadmill </h3>
                        <p class="text-gray-600 mb-4">.</p>
                        <a href="diklik1.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
    </section>

    <!--Matras Yoga-->
    <section>
        <h1 class="text-3xl font-bold mb-4 text-center mt-6 border border-collapse py-3 px-2">Matras Yoga</h1>
        <div id="Sepeda Statis" class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- Kartu Produk 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/treadmill.png" alt="Treadmill 1" class="w-auto h-48 py-2 px-2 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">WalkingPad A1 Pro</h3>
                        <p class="text-gray-600 mb-4">Treadmill elektrik dengan berbagai fitur canggih untuk latihan optimal di rumah.</p>
                        <a href="diklik3.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
                </div>
                <!-- Kartu Produk 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/treadmill2.png" alt="Treadmill 2" class="w-auto h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Treadmill</h3>
                        <p class="text-gray-600 mb-4"></p>
                        <a href="diklik1.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
                </div>
                <!-- Kartu Produk 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="img/u-treadmill.jpg" alt="Treadmill 3" class="w-auto h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">Treadmill </h3>
                        <p class="text-gray-600 mb-4">.</p>
                        <a href="diklik1.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:bg-[#BDE8F5] hover:text-[#0F2854] transition duration-300">Lihat Detail</a>
                    </div>
    </section>
    

</body>
</html>