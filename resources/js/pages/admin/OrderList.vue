<template>
    <div class="bg-[#F4F4F4] min-h-screen w-full pb-10 font-sans text-[#333]">
        <div
            class="bg-white border-b-2 border-[#BF0000] sticky top-0 z-20 shadow-md"
        >
            <div
                class="max-w-2xl mx-auto px-4 h-14 flex items-center justify-between"
            >
                <h1 class="text-lg font-bold tracking-tight">我的訂單</h1>
            </div>
        </div>

        <div class="max-w-2xl mx-auto px-0 sm:px-4 mt-3">
            <div class="space-y-4">
                <div
                    v-for="order in orders"
                    :key="order.id"
                    class="bg-white border-y sm:border border-gray-200 shadow-sm overflow-hidden"
                >
                    <div
                        class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-[#F9F9F9]"
                    >
                        <div class="flex flex-col gap-1">
                            <span class="text-[11px] text-gray-500 leading-none"
                                >訂購日期：{{ order.created_at }}</span
                            >
                            <span class="text-xs font-bold">
                                訂單編號：<span
                                    class="text-[#BF0000] underline"
                                    >{{ order.order_no }}</span
                                >
                            </span>
                        </div>
                        <router-link :to="`/admin/order/${order.id}`">
                            <button
                                class="bg-[#A00000] text-white px-3 py-1 text-xs font-bold rounded-sm hover:bg-[#BF0000] hover:text-white transition-colors cursor-pointer"
                            >
                                查看明細
                            </button>
                        </router-link>
                    </div>

                    <div class="divide-y divide-gray-50">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="p-4 flex gap-4 items-start hover:bg-gray-50 transition-colors"
                        >
                            <div class="relative group">
                                <img
                                    :src="
                                        '/storage/' +
                                        item.product.images[0].path
                                    "
                                    class="w-20 h-20 border border-gray-200 object-cover rounded-sm"
                                />
                                <div
                                    v-if="item.is_return"
                                    class="absolute top-0 left-0 bg-black/60 text-white text-[10px] px-1"
                                >
                                    退貨
                                </div>
                            </div>

                            <div
                                class="flex-1 flex flex-col min-h-[80px] justify-between"
                            >
                                <div>
                                    <h3
                                        class="text-sm font-medium line-clamp-2 leading-snug mb-1 text-[#333] hover:text-[#BF0000] cursor-pointer"
                                    >
                                        {{ item.product.title }}
                                    </h3>
                                </div>

                                <div class="flex justify-between items-end">
                                    <div class="flex flex-col">
                                        <span class="text-xs text-gray-500"
                                            >購買價格</span
                                        >
                                        <span
                                            class="text-sm font-bold text-[#BF0000]"
                                        >
                                            NT${{
                                                item.total_price.toLocaleString()
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="px-4 py-3 bg-[#FFF9F9] border-t border-gray-100 flex justify-between items-center"
                    >
                        <div class="flex items-baseline gap-1">
                            <span class="text-xs text-gray-600"
                                >共 {{ order.items.length }} 筆，總計:</span
                            >
                            <span class="text-xl font-bold text-[#BF0000]"
                                >NT$
                                {{ order.total_price.toLocaleString() }}</span
                            >
                        </div>

                        <div class="flex gap-2">
                            <button
                                v-if="order.status.length === 1"
                                @click="handlePayment(order.id)"
                                class="bg-[#BF0000] text-white px-5 py-2 text-sm font-bold rounded-sm shadow-md hover:bg-[#A00000] active:transform active:scale-95 transition-all cursor-pointer"
                            >
                                去付款
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import axios from "axios";
import { onMounted, ref } from "vue";
import { AuthStore } from "../../store/auth";

const auth = AuthStore();

const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};

const orders = ref(null);

onMounted(async () => {
    try {
        const res = await axios.get("/api/orders", httpHeaders);
        orders.value = res.data;
        console.log(res.data);
    } catch (err) {
        console.log(err);
    }
});
</script>
