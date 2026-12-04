<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Jurusan PPLG</title>
    <!-- Tailwind CSS CDN (langsung jalan tanpa perlu npm run dev) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-[#EBF2FA] text-slate-800 antialiased">

    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-[#1273C4] text-white flex flex-col justify-between p-5 shrink-0">
            <div>
                <!-- Logo & Header Jurusan -->
                <div class="flex items-center gap-3 mb-10 px-2">
                    <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center overflow-hidden shrink-0 shadow-sm">
                        <!-- Ganti src dengan asset logo kamu jika ada, misal: <?php echo e(asset('img/logo-pplg.png')); ?> -->
                        <div class="w-full h-full bg-gradient-to-br from-[#0F766E] via-[#1273C4] to-white flex items-center justify-center">
                            <span class="text-white font-bold text-lg">P</span>
                        </div>
                    </div>
                    <div>
                        <h2 class="font-bold text-sm leading-tight">Jurusan PPLG</h2>
                        <p class="text-[11px] text-blue-100 tracking-wide">SMKN 4 TASIKMALAYA</p>
                    </div>
                </div>

                <!-- Menu Navigasi -->
                <nav class="space-y-2">
                    <a href="<?php echo e(url('/dashboard')); ?>"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/><?php /**PATH C:\laragon\www\asas-nina-laravel13\resources\views/guru.blade.php ENDPATH**/ ?>