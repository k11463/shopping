<!-- resources/js/pages/NotFound.vue -->
<template>
    <div
        class="min-h-screen bg-[#F4F4F4] flex flex-col items-center justify-center font-sans"
    >
        <div class="text-center px-4">
            <h1 class="text-9xl font-black text-[#BF0000] mb-4">404</h1>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                找不到這個頁面
            </h2>
            <p class="text-gray-500 text-sm mb-8">
                你輸入的網址不存在或已被移除
            </p>
            <router-link to="/">
                <button
                    class="bg-[#BF0000] text-white px-10 py-3 font-bold hover:bg-[#A00000] transition-colors cursor-pointer"
                >
                    回首頁
                </button>
            </router-link>
        </div>
    </div>
</template>
