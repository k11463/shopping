<template>
    <header
        class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-[100] w-full"
    >
        <div
            class="max-w-[1200px] mx-auto px-4 py-4 flex items-center justify-between gap-8"
        >
            <site-name></site-name>

            <div class="flex-1 max-w-[700px]">
                <div
                    class="flex border-2 border-[#bf0000] rounded-sm overflow-hidden"
                >
                    <input
                        type="text"
                        placeholder="想找什麼商品？"
                        class="flex-1 px-4 py-2 outline-none text-sm"
                        v-model="searchValue"
                        @keyup.enter="HandleSearch"
                    />
                    <button
                        class="bg-[#bf0000] text-white px-6 py-2 hover:bg-red-700"
                        @click="HandleSearch"
                    >
                        <span class="text-sm font-bold">搜尋</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-6 text-gray-600 text-xs">
                <router-link to="/login">
                    <div
                        class="flex flex-col items-center cursor-pointer hover:text-[#bf0000]"
                    >
                        <span>👤</span><span>登入/註冊</span>
                    </div>
                </router-link>
                <div
                    class="flex flex-col items-center cursor-pointer hover:text-[#bf0000] relative"
                >
                    <span>🛒</span><span>購物車</span>
                </div>
            </div>
        </div>

        <div class="bg-white border-t border-gray-100">
            <div
                class="max-w-[1200px] mx-auto px-4 flex gap-8 text-sm font-bold text-gray-700 py-2"
            >
                <a href="#" class="hover:text-[#bf0000]">☰ 商品分類</a>
                <a href="#" class="hover:text-[#bf0000]">優惠券</a>
                <a href="#" class="hover:text-[#bf0000]">天天免運</a>
                <a href="#" class="hover:text-[#bf0000]">日本購物</a>
            </div>
        </div>
    </header>
</template>

<script setup>
import { useSearchStore } from "../store/search";
import { ref } from "vue";
import SiteName from "./SiteName.vue";

const searchValue = ref("");
const searchStore = useSearchStore();
const HandleSearch = () => {
    searchStore.setSearchKey(searchValue);
};
</script>
