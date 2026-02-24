<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
      <!--navbar-->
    <nav>
        <div class="container mx-auto flex items-center justify-between">
            <a href="" class="w-32"><img src="img/logoukk-removebg-preview.png" /></a>
            <div class="space-x-6 font-semibold">
                <a class="hover:text-red-500" href="index.php">Beranda</a>
                <a class="hover:text-red-500" href="loginterlebihdahulu.php">Kategori</a>
                <a class="hover:text-red-500" href="loginterlebihdahulu.php">Ketentuan</a>
                <a class="hover:text-red-500" href="loginterlebihdahulu.php">Cara Pemesanan</a> 
                <a class="hover:text-red-500" href="loginterlebihdahulu.php">Log Aktivitas</a>
            </div>
            <botton class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl"><a href="login.php">Masuk</a></botton>
        </div>
    </nav>
    <!--berhasil-->
    <section class="px-6 container mx-auto flex justify-between items-center flex-col">
    <div class="container mx-auto px-6 bg-[#BDE8F5] text-[#0F2854] rounded-2xl p-8 inline text-center">
        <h1 class="text-2xl font-bold ">Login Terlebih Dahulu!</h1><br>
        <button><a href="login.php" class="border border-[#0F2854] px-4 py-2 rounded-lg">Masuk</a></button>
        <button><a href="register.php" class="border border-[#0F2854] px-4 py-2 rounded-lg">Daftar</a></button>
    </div>
 </section>
</body>
</html>