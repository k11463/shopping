<template>
    <div class="bg-gray-100 min-h-screen p-4">
        <div class="max-w-[1200px] mx-auto">
            <h1 class="text-xl font-bold text-gray-800 mb-5 flex items-center">
                <span class="bg-red-500 w-1 h-6 mr-2"></span>
                猜你喜歡
            </h1>

            <div
                v-if="loading"
                class="flex flex-col items-center justify-center py-20"
            >
                <div
                    class="animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-[#bf0000]"
                ></div>
                <p class="mt-4 text-gray-500 font-medium tracking-wider">
                    正在為您搜尋精選商品...
                </p>
            </div>

            <div
                v-else-if="FilteredProducts.length === 0"
                class="text-center py-20 text-gray-500"
            >
                <p class="text-xl">
                    🔍 找不到與「{{ searchStore.getSearchKey() }}」相符的商品
                </p>
                <p class="mt-2">請嘗試搜尋其他關鍵字看看吧！</p>
            </div>

            <div
                v-else
                class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3"
            >
                <div
                    v-for="product in FilteredProducts"
                    :key="product.id"
                    class="bg-white group cursor-pointer hover:outline hover:outline-2 hover:outline-red-500 transition-all relative"
                >
                    <div
                        class="aspect-square bg-gray-50 flex items-center justify-center relative overflow-hidden"
                    >
                        <img
                            :src="
                                product?.images[0]?.path
                                    ? '/storage/' + product?.images[0]?.path
                                    : ''
                            "
                            class="text-4xl group-hover:scale-110 transition-transform"
                        />
                        <div
                            class="absolute top-0 left-0 bg-gray-800/60 text-white text-[10px] px-1.5 py-0.5"
                        >
                            {{ product.category.name }}
                        </div>
                    </div>

                    <div class="p-2 flex flex-col h-[100px] justify-between">
                        <div>
                            <h3
                                class="text-sm text-gray-700 line-clamp-2 leading-snug group-hover:text-red-600"
                            >
                                {{ product.title }}
                            </h3>
                        </div>

                        <div>
                            <div class="flex items-baseline text-red-500">
                                <span class="text-xs font-bold">$</span>
                                <span class="text-lg font-bold">{{
                                    product.price
                                }}</span>
                            </div>
                            <div class="flex justify-between items-center mt-1">
                                <div class="text-[10px] text-gray-400">
                                    近期銷量 99+
                                </div>
                                <div
                                    class="text-[10px] text-orange-400 text-xs"
                                >
                                    ★ 4.9
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import { useSearchStore } from "../store/search";
import axios from "axios";

const products = ref([]);
const loading = ref(true);
const searchStore = useSearchStore();

onMounted(async () => {
    try {
        const response = await axios.get("/api/products");
        products.value = response.data;
    } catch (error) {
        console.error("撈取失敗:", error);
    } finally {
        loading.value = false;
    }
});

const FilteredProducts = computed(() => {
    return products.value.filter((item) =>
        item.title
            .toLowerCase()
            .includes(searchStore.getSearchKey().toLowerCase()),
    );
});
</script>
