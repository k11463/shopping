<template>
    <div class="bg-[#F4F4F4] min-h-screen w-full pb-10 font-sans text-[#333]">
        <div class="bg-white/80 backdrop-blur-md sticky top-0 z-20">
            <div class="max-w-2xl mx-auto px-4 h-16 flex items-center">
                <div class="flex-1 text-center">
                    <h1
                        class="text-lg font-black tracking-[0.2em] text-gray-900"
                    >
                        {{ pageTitle }}
                    </h1>
                </div>
            </div>
        </div>

        <div class="max-w-2xl mx-auto px-0 sm:px-4 mt-3">
            <div class="space-y-4" v-if="orders && orders.length > 0">
                <div
                    v-for="(order, index) in orders"
                    :key="order.id"
                    class="bg-white border-y sm:border border-gray-200 shadow-sm overflow-hidden"
                >
                    <!-- 頂部：日期 + 狀態標籤 -->
                    <div
                        class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-[#F9F9F9]"
                    >
                        <div class="flex flex-col gap-1">
                            <span
                                class="text-[11px] text-gray-400 leading-none"
                            >
                                訂單建立時間：{{ order.created_at }}
                            </span>
                            <span class="text-xs font-bold">
                                訂單編號：<span class="text-[#BF0000]">{{
                                    order.order_no
                                }}</span>
                            </span>
                        </div>

                        <!-- 狀態標籤 -->
                        <span
                            class="text-[12px] bg-[#BF0000] text-white font-bold px-3 py-1 rounded-full"
                        >
                            {{ orderStatusText(order.status?.length) }}
                        </span>
                    </div>

                    <!-- 訂單進度條 -->
                    <div class="px-4 pt-4 pb-2">
                        <div class="flex items-center justify-between mb-1">
                            <span
                                v-for="(step, i) in orderSteps"
                                :key="i"
                                class="text-[10px] font-medium flex-1 text-center"
                                :class="
                                    i < order.status?.length
                                        ? 'text-[#BF0000]'
                                        : 'text-gray-300'
                                "
                            >
                                {{ step }}
                            </span>
                        </div>
                        <div
                            class="relative h-1.5 bg-gray-100 rounded-full overflow-hidden"
                        >
                            <div
                                class="absolute left-0 top-0 h-full bg-[#BF0000] rounded-full transition-all duration-500"
                                :style="{
                                    width:
                                        (order.status?.length /
                                            orderSteps.length) *
                                            100 +
                                        '%',
                                }"
                            />
                        </div>
                        <div class="flex justify-between mt-1">
                            <div
                                v-for="(step, i) in orderSteps"
                                :key="i"
                                class="flex-1 flex justify-center"
                            >
                                <div
                                    class="w-2 h-2 rounded-full"
                                    :class="
                                        i < order.status?.length
                                            ? 'bg-[#BF0000]'
                                            : 'bg-gray-200'
                                    "
                                />
                            </div>
                        </div>
                    </div>

                    <!-- 商品列表 -->
                    <div class="divide-y divide-gray-50 px-4">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="py-3 flex gap-3 items-center"
                        >
                            <img
                                :src="
                                    item.product.images?.length
                                        ? `/storage/${item.product.images[0].path}`
                                        : ''
                                "
                                class="w-16 h-16 border border-gray-100 object-cover rounded-sm flex-shrink-0"
                            />
                            <div class="min-w-0">
                                <h3
                                    @click="
                                        router.push(
                                            `/product/details/${item.product.id}`,
                                        )
                                    "
                                    class="text-sm font-medium line-clamp-2 leading-snug text-[#333] cursor-pointer hover:text-[#BF0000]"
                                >
                                    {{ item.product.title }}
                                </h3>
                                <p class="text-xs text-gray-400 mt-1">
                                    x{{ item.amount }}
                                </p>
                            </div>
                            <span
                                class="text-sm font-bold text-[#BF0000] flex-shrink-0 flex-1 flex justify-end"
                            >
                                NT$ {{ item.total_price.toLocaleString() }}
                            </span>
                        </div>
                    </div>

                    <!-- 底部：總計 + 按鈕 -->
                    <div
                        class="px-4 py-3 bg-[#FFF9F9] border-t border-gray-100 flex justify-between items-center"
                    >
                        <div class="flex items-baseline gap-1">
                            <span class="text-xs text-gray-500"
                                >共 {{ order.items?.length }} 件，總計</span
                            >
                            <span class="text-lg font-bold text-[#BF0000]">
                                NT$ {{ order.total_price?.toLocaleString() }}
                            </span>
                        </div>

                        <div class="flex gap-2">
                            <div v-if="order.status?.length < 3">
                                <button
                                    @click="
                                        OrderActionConfirm(
                                            '取消訂單確認',
                                            '確定要取消訂單嗎? 確認後無法反悔喔?',
                                            () =>
                                                HandleRemoveOrder(
                                                    order.id,
                                                    index,
                                                ),
                                        )
                                    "
                                    class="bg-white border border-gray-300 text-gray-500 px-5 py-2 text-sm font-bold cursor-pointer"
                                >
                                    取消訂單
                                </button>
                            </div>
                            <div
                                v-if="
                                    order.user_id === auth.user?.id &&
                                    order.is_review == false &&
                                    order.status.length >= 6
                                "
                            >
                                <router-link
                                    :to="`/admin/order/${order.id}/comment`"
                                >
                                    <button
                                        class="bg-white border border-gray-300 text-gray-500 px-5 py-2 text-sm font-bold cursor-pointer"
                                    >
                                        給予評價
                                    </button>
                                </router-link>
                            </div>
                            <router-link
                                :to="`/admin/order/${order.id}/${route.params.role}`"
                            >
                                <button
                                    class="bg-white border border-[#BF0000] text-[#BF0000] px-5 py-2 text-sm font-bold cursor-pointer"
                                >
                                    查看明細
                                </button>
                            </router-link>
                            <button
                                v-if="order.status?.length === 1"
                                @click="
                                    router.push(
                                        `/admin/order/${order.id}/buyer`,
                                    )
                                "
                                class="bg-[#BF0000] text-white px-5 py-2 text-sm font-bold shadow-sm hover:bg-[#A00000] cursor-pointer"
                            >
                                去付款
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 空狀態 -->
            <div
                v-else
                class="flex flex-col items-center justify-center py-20 px-4"
            >
                <div class="bg-gray-200 p-6 rounded-full mb-4">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-12 w-12 text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                        />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">
                    目前沒有任何訂單喔～
                </h3>
                <p class="text-sm text-gray-500 mb-8">
                    快去挑選一些喜歡的商品吧！
                </p>
                <router-link to="/">
                    <button
                        class="bg-[#BF0000] text-white px-10 py-3 rounded-md font-bold shadow-sm hover:bg-[#A00000] transition-colors cursor-pointer"
                    >
                        回首頁逛逛
                    </button>
                </router-link>
            </div>
        </div>

        <confirm-model
            v-model:open="modalConfigs.open"
            :title="modalConfigs.title"
            :content="modalConfigs.content"
            @confirm="modalConfigs.confirm"
        />
        <Toast ref="toast" />
    </div>
</template>

<script setup>
import axios from "axios";
import { computed, onMounted, ref, watch } from "vue";
import { AuthStore } from "../../store/auth";
import ConfirmModel from "../../components/ConfirmModel.vue";
import Toast from "../../components/Toast.vue";
import { useRoute } from "vue-router";
import router from "../../router";

const route = useRoute();
const auth = AuthStore();
const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};

const toast = ref(null);

const orders = ref(null);

const modalConfigs = ref({
    open: false,
    title: "",
    content: "",
    confirm: null,
});

const HandleRemoveOrder = async (orderID, index) => {
    try {
        const res = await axios.delete(
            `/api/order/delete/${orderID}`,
            httpHeaders,
        );
        toast.value.Show(res.data);
        orders.value.splice(index, 1);
    } catch (err) {
        const data = err.response.data;
        if (data.error) {
            toast.value.Show(data.error, true);
        }
        console.log(err.response.data);
    }
};

const orderSteps = [
    "訂單成立",
    "付款確認",
    "訂單已發貨",
    "抵達門市",
    "買家已收貨",
    "訂單完成",
];

const orderStatusText = (statusLength) => {
    const map = {
        1: "待付款",
        2: "待出貨",
        3: "運送中",
        4: "待取貨",
        5: "已收貨",
        6: "已完成",
    };
    return map[statusLength] ?? "未知";
};

watch(
    () => route.params,
    async (role) => {
        try {
            await GetOrders();
        } catch (err) {
            console.log(err);
        }
    },
);

const pageTitle = computed(() => {
    if (route.params.statusIndex) {
        switch (route.params.statusIndex) {
            case "1":
                return "待付款訂單";
            case "2":
                return "待出貨訂單";
            case "3":
                return "已出貨訂單";
            case "5":
                return "待完成訂單";
            case "6":
                return "已完成訂單";
        }
    }
    return "全部訂單";
});

const GetOrders = async () => {
    orders.value = [];
    try {
        if (route.params.role) {
            let url = `/api/orders/${route.params.role}`;
            const index = route.params.statusIndex;
            if (index) url += `/${index}`;
            const res = await axios.get(url, httpHeaders);
            orders.value = res.data;
            console.log(res.data);
        }
        // console.log(orders.value);
    } catch (err) {
        console.log(err.response.data);
    }
};

onMounted(async () => {
    try {
        await GetOrders();
    } catch (err) {
        console.log(err);
    }
});
</script>
