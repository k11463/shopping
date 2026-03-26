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
                <div v-if="auth.user" ref="userMenuRef" class="relative group">
                    <div
                        class="flex flex-col items-center cursor-pointer transition-colors duration-200 hover:text-[#bf0000]"
                        @click="ToggleMenu"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 mb-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                            />
                        </svg>
                        <div class="flex items-center gap-1">
                            <span class="font-medium tracking-wide">{{
                                auth.user.name
                            }}</span>
                            <span
                                class="w-0 h-0 border-l-[4px] border-l-transparent border-r-[4px] border-r-transparent border-t-[4px] transition-transform duration-300"
                                :class="{
                                    'rotate-180': isMenuOpen,
                                    'border-t-gray-400': !isMenuOpen,
                                    'border-t-[#bf0000]': isMenuOpen,
                                }"
                            ></span>
                        </div>
                    </div>

                    <transition name="fade-slide">
                        <div
                            v-if="isMenuOpen"
                            class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-28 bg-white border border-gray-200 shadow-xl rounded-sm z-[110] py-1"
                        >
                            <router-link
                                to="/profile"
                                class="flex items-center px-4 py-2.5 text-gray-600 hover:bg-red-50 hover:text-[#bf0000] justify-center"
                                @click="isMenuOpen = false"
                            >
                                會員中心
                            </router-link>
                            <button
                                @click="HandleLogout"
                                class="flex items-center w-full px-4 py-2.5 text-gray-600 hover:bg-red-50 hover:text-[#bf0000] border-t border-gray-50 justify-center cursor-pointer"
                            >
                                登出帳號
                            </button>
                        </div>
                    </transition>
                </div>

                <router-link v-else to="/login">
                    <div
                        class="flex flex-col items-center cursor-pointer hover:text-[#bf0000]"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 mb-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                            />
                        </svg>
                        <span>登入/註冊</span>
                    </div>
                </router-link>

                <div
                    class="flex flex-col items-center cursor-pointer hover:text-[#bf0000]"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6 mb-0.5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                        />
                    </svg>
                    <span>購物車</span>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { useSearchStore } from "../store/search";
import { ref, onMounted, onUnmounted } from "vue";
import SiteName from "./SiteName.vue";
import { AuthStore } from "../store/auth";

const auth = AuthStore();

const searchValue = ref("");
const searchStore = useSearchStore();

const isMenuOpen = ref(false);
const userMenuRef = ref(null); // 全域點擊關閉選單用
const ToggleMenu = () => {
    isMenuOpen.value = !isMenuOpen.value;
};
const HandleOutsideClick = (event) => {
    // 選單開著時點擊外面關閉選單用
    if (
        isMenuOpen.value &&
        userMenuRef.value &&
        !userMenuRef.value.contains(event.target)
    ) {
        isMenuOpen.value = false;
    }
};

const HandleLogout = () => {
    auth.Logout();
};

const HandleSearch = () => {
    searchStore.setSearchKey(searchValue.value);
};

onMounted(async () => {
    if (auth.token && !auth.user) {
        try {
            await auth.FetchUser();
        } catch (err) {
            console.error("抓取用戶資料失敗:", err);
        }
    }

    // 監聽選單用
    document.addEventListener("click", HandleOutsideClick);
});

onUnmounted(() => {
    // 解除監聽
    document.removeEventListener("click", HandleOutsideClick);
});
</script>

<style scoped>
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.2s ease;
}
.fade-slide-enter-from,
.fade-slide-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>
