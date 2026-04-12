<template>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-baseline gap-4 mb-6">
                <h1 class="text-2xl font-bold text-[#BF0000]">購物車</h1>
                <span class="text-gray-500 text-sm">您的商品清單</span>
            </div>

            <!-- 商品資訊區塊 -->
            <div class="w-full bg-white shadow-sm border border-gray-200 mb-8">
                <div
                    class="hidden md:grid grid-cols-12 bg-gray-50 p-4 border-b text-sm font-medium text-gray-600"
                >
                    <div class="col-span-6">商品資訊</div>
                    <div class="col-span-2 text-center">單價</div>
                    <div class="col-span-2 text-center">數量</div>
                    <div class="col-span-2 text-right">小計</div>
                </div>

                <div
                    v-for="item in carts"
                    :key="item.productID"
                    class="grid grid-cols-1 md:grid-cols-12 p-4 items-center border-b last:border-0"
                >
                    <div class="col-span-6 flex items-center gap-4">
                        <div class="w-24 h-24 bg-gray-100 shrink-0">
                            <img
                                :src="'/storage/' + item.productImage"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 class="font-bold text-gray-800 line-clamp-2">
                                {{ item.productTitle }}
                            </h3>
                        </div>
                    </div>

                    <div class="col-span-2 text-center py-2 md:py-0">
                        <span class="md:hidden text-gray-400 mr-2">單價:</span>
                        NT${{ item.productPrice }}
                    </div>

                    <div class="col-span-2 flex justify-center py-2 md:py-0">
                        <div class="flex border border-gray-300">
                            <button
                                @click="if (item.amount > 1) item.amount--;"
                                class="w-8 h-8 flex items-center justify-center border-r border-gray-200 hover:bg-gray-50 disabled:opacity-50 cursor-pointer disabled:cursor-not-allowed"
                                :disabled="item.amount <= 1"
                            >
                                <span
                                    class="text-gray-600 font-bold text-lg leading-none"
                                    >-</span
                                >
                            </button>

                            <input
                                type="number"
                                v-model.number="item.amount"
                                class="w-12 h-8 text-center focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                            />

                            <button
                                @click="item.amount++"
                                class="w-8 h-8 flex items-center justify-center border-r border-gray-200 hover:bg-gray-50 disabled:opacity-50 cursor-pointer disabled:cursor-not-allowed"
                                :disabled="item.amount >= item.productStock"
                            >
                                <span
                                    class="text-gray-600 font-bold text-lg leading-none"
                                    >+</span
                                >
                            </button>
                        </div>
                    </div>

                    <div
                        class="col-span-2 text-right py-2 md:py-0 font-bold text-[#BF0000] text-lg"
                    >
                        <span class="md:hidden text-gray-400 mr-2">小計:</span>
                        NT${{ item.totalPrice }}
                    </div>
                </div>
            </div>
            <!-- 商品資訊區塊 -->

            <!-- 結帳區塊 -->
            <div
                class="w-full mt-10 bg-white border border-gray-200 py-4 px-6 shadow-sm"
            >
                <div class="flex flex-row items-center justify-end">
                    <div class="flex items-center gap-6">
                        <div class="flex flex-col items-end">
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs text-gray-400 font-light"
                                    >含稅金及運費</span
                                >
                                <span class="text-sm font-bold text-gray-700"
                                    >總計金額</span
                                >
                                <span class="text-xl font-bold text-[#BF0000]">
                                    NT${{ totalPrice }}
                                </span>
                            </div>
                        </div>

                        <button
                            class="bg-[#BF0000] text-white px-4 py-2 text-base font-bold rounded-sm shadow-md hover:brightness-110 active:scale-95 transition-all cursor-pointer"
                        >
                            前往結帳
                        </button>
                    </div>
                </div>
            </div>
            <!-- 結帳區塊 -->
        </div>
    </div>
</template>

<script setup>
import axios from "axios";
import { computed, onMounted, ref, watch } from "vue";
import { AuthStore } from "../store/auth";

const auth = AuthStore();
const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};

const originalCarts = ref(null);
const carts = ref([]);
const totalPrice = computed(() => {
    // 累加值 (sum)：上一次執行完函式後回傳的結果
    // 當前元素 (item)：陣el中現在輪到的那個物件
    // 第二個參數為預設值 0
    return carts.value.reduce((sum, item) => sum + item.totalPrice, 0);
});
watch(
    () => carts.value,
    (newCarts) => {
        newCarts.forEach((item) => {
            // 當數量變動，直接更新該物件內的 totalPrice
            item.totalPrice = item.productPrice * item.amount;
        });
    },
    { deep: true }, // 開啟深度監聽，才能偵測到陣列內部物件屬性的變化
);

onMounted(async () => {
    const res = await axios.get("/api/user/carts", httpHeaders);
    originalCarts.value = res.data;
    res.data.forEach((element) => {
        carts.value.push({
            productID: element.product.id,
            productTitle: element.product.title,
            productImage: element.product.images[0].path,
            productPrice: element.product.price,
            productStock: element.product.stock,
            amount: element.amount_at_added,
            totalPrice: element.product.price * element.amount_at_added,
        });
    });
});
</script>
