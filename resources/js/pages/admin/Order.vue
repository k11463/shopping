<template>
    <div class="bg-[#F2F2F2] min-h-screen w-full pb-10 font-sans text-[#333]">
        <div class="max-w-3xl mx-auto px-0 sm:px-4">
            <div
                class="bg-white p-3 border-b border-gray-100 sticky top-0 z-10 shadow-sm flex justify-between items-center text-sm"
            >
                <button
                    class="flex items-center gap-1 text-gray-600 hover:text-[#BF0000]"
                >
                    <ChevronLeftIcon class="w-5 h-5" />
                    <span>返回上一頁</span>
                </button>
                <div class="text-xs text-gray-500">
                    訂單編號：{{ orderData?.order_no }}
                </div>
            </div>

            <div class="bg-white mt-3 p-6 border-b-2 border-[#BF0000]">
                <div
                    class="flex justify-between items-start mb-8 text-center text-xs text-gray-600 relative"
                >
                    <div
                        class="absolute top-4 left-0 right-0 h-0.5 bg-gray-200 z-0"
                    ></div>
                    <div
                        class="absolute top-4 left-0 h-0.5 bg-[#BF0000] z-0"
                        :style="{ width: orderData?.status.length * 20 + '%' }"
                    ></div>

                    <div
                        v-for="(step, index) in orderStatus"
                        :key="index"
                        class="relative z-10 flex-1 flex flex-col items-center"
                    >
                        <component
                            :is="step.icon"
                            class="w-8 h-8 p-1.5 rounded-full border-2 transition-all duration-300"
                            :class="[
                                index <= orderData?.status.length - 1
                                    ? 'bg-[#BF0000] text-white border-[#BF0000]'
                                    : 'bg-white text-gray-400 border-gray-200',
                            ]"
                        />
                        <p
                            class="mt-2 font-medium"
                            :class="
                                index <= orderData?.status.length - 1
                                    ? 'text-[#BF0000]'
                                    : 'text-gray-600'
                            "
                        >
                            {{ step.title }}
                        </p>
                        <p class="text-[10px] text-gray-400">{{ step.time }}</p>
                    </div>
                </div>

                <!-- 互動區塊 -->
                <div
                    class="border-t border-dotted border-gray-200 pt-4 flex flex-col items-center gap-3"
                >
                    <div
                        class="border-dotted border-gray-200 pt-4 pb-4 flex flex-col items-center gap-3"
                    >
                        <p class="text-sm text-gray-500">
                            {{ actionArea[orderData?.status.length - 1]?.text }}
                        </p>
                        <div
                            class="flex flex-wrap gap-2 justify-center"
                            v-if="
                                actionArea[orderData?.status.length - 1]
                                    ?.buttons.length > 0
                            "
                        >
                            <button
                                v-for="button in actionArea[
                                    orderData?.status.length - 1
                                ]?.buttons"
                                :class="
                                    button.color === 'red'
                                        ? 'bg-[#BF0000] text-white px-8 py-2 text-sm font-bold shadow-sm hover:bg-[#A00000]'
                                        : 'bg-white border border-gray-300 text-gray-700 px-6 py-2 text-sm font-bold hover:bg-gray-50'
                                "
                                class="cursor-pointer"
                                @click="button.action"
                            >
                                {{ button.text }}
                            </button>
                        </div>
                    </div>
                </div>
                <!-- 互動區塊 -->
            </div>

            <div class="max-w-5xl mx-auto bg-white p-8 font-sans text-[#333]">
                <div class="flex flex-col md:flex-row items-start">
                    <div
                        class="w-full md:w-1/4 pr-4 border-b-2 md:border-b-0 border-gray-100 mb-6 md:mb-0"
                    >
                        <h3
                            class="text-lg font-bold border-b-2 border-gray-100 pb-2 mb-4"
                        >
                            收件地址
                        </h3>
                        <div class="space-y-2 text-sm">
                            <p class="font-bold text-base">
                                {{ orderData?.user?.name }}
                            </p>
                            <p class="text-gray-500">
                                {{ PhoneFormated(orderData?.user?.phone) }}
                            </p>
                            <p class="leading-relaxed">
                                {{ orderData?.user?.address }}
                            </p>
                        </div>
                    </div>

                    <div
                        class="flex-1 w-full md:border-l border-gray-100 pl-0 md:pl-12 relative min-h-[150px]"
                    >
                        <div
                            class="flex flex-col md:items-end mb-10 text-gray-400 text-xs"
                        >
                            <p>{{ $siteName.split(" ")[1] }} - 隔日到貨</p>
                            <p class="mt-1">
                                貨運單號：<span
                                    class="text-gray-600 font-mono"
                                    >{{
                                        orderData?.shipping_no || "尚未出貨"
                                    }}</span
                                >
                            </p>
                        </div>

                        <div class="space-y-2 relative">
                            <div
                                class="absolute left-[5.5px] top-2 bottom-2 w-0.5 bg-gray-100"
                            ></div>

                            <div
                                v-for="(status, index) in shippingStatus"
                                :key="index"
                                class="flex items-start gap-6 relative"
                            >
                                <div
                                    :class="[
                                        'z-10 w-3 h-3 rounded-full mt-1.5',
                                        index === 0
                                            ? 'bg-[#00A99D] shadow-[0_0_0_4px_rgba(0,169,157,0.1)]'
                                            : 'bg-gray-300',
                                    ]"
                                ></div>

                                <div
                                    class="flex flex-col sm:flex-row flex-1 text-sm sm:gap-10"
                                >
                                    <span
                                        class="w-32 font-medium text-gray-400 shrink-0"
                                    >
                                        {{ status.time }}
                                    </span>
                                    <span
                                        :class="[
                                            'flex-1 leading-relaxed',
                                            index === 0
                                                ? 'font-bold text-[#00A99D]'
                                                : 'text-gray-600',
                                        ]"
                                    >
                                        {{ status.text }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 商品區塊 -->
            <div class="bg-white mt-3 border border-gray-200 overflow-hidden">
                <div
                    class="p-4 border-b border-gray-100 flex justify-between items-center"
                >
                    <div class="flex items-center gap-2">
                        <span
                            class="bg-[#BF0000] text-white text-[10px] px-1 font-bold rounded-sm"
                            >優良商店</span
                        >
                        <span
                            class="text-sm font-bold text-[#BF0000] cursor-pointer"
                        >
                            【 {{ orderData?.shop?.name }}】
                        </span>
                    </div>
                    <button
                        class="bg-[#BF0000] text-white text-xs font-bold px-4 py-1.5 rounded-sm shadow-sm hover:bg-[#A00000] transition-colors cursor-pointer"
                    >
                        查看店家
                    </button>
                </div>

                <div class="divide-y divide-gray-100">
                    <div
                        v-for="item in orderData?.items"
                        :key="item.id"
                        class="p-4 flex gap-4 items-center"
                    >
                        <div
                            class="w-20 h-20 border border-gray-100 flex-shrink-0 p-1 bg-white"
                        >
                            <img
                                :src="`/storage/${item.product?.images[0]?.path}`"
                                class="w-full h-full object-contain"
                            />
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3
                                class="text-sm text-[#333] font-medium leading-snug line-clamp-2 hover:underline cursor-pointer"
                            >
                                {{ item.product?.title }}
                            </h3>
                            <p class="text-xs text-gray-600 mt-1">
                                數量：{{ item.amount }}
                            </p>
                        </div>

                        <div class="text-right w-28 flex-shrink-0">
                            <p class="text-lg font-bold text-[#BF0000]">
                                NT$ {{ item.total_price.toLocaleString() }}
                            </p>
                            <span class="text-[10px] text-gray-500"
                                >（含稅 / 免運費）</span
                            >
                        </div>
                    </div>
                </div>

                <div
                    class="bg-gray-50 p-4 border-t border-gray-100 text-right text-sm space-y-2"
                >
                    <div
                        class="flex justify-end gap-5 pt-2 border-t border-dotted border-gray-200 items-center"
                    >
                        <span class="text-base font-bold">訂單總金額</span>
                        <span class="text-xl font-bold text-[#BF0000]"
                            >NT$
                            {{ orderData?.total_price.toLocaleString() }}</span
                        >
                    </div>
                </div>
            </div>
            <!-- 商品區塊 -->

            <ConfirmModel
                v-model:open="confirmModal.isOpen"
                :title="confirmModal.title"
                :content="confirmModal.content"
                @confirm="confirmModal.next"
            />
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import {
    ChevronLeftIcon,
    ShoppingBagIcon,
    CreditCardIcon,
    TruckIcon,
    CheckBadgeIcon,
    StarIcon,
} from "@heroicons/vue/24/outline";
import axios from "axios";
import { AuthStore } from "../../store/auth";
import { useRoute } from "vue-router";
import ConfirmModel from "../../components/ConfirmModel.vue";

const route = useRoute();
const auth = AuthStore();
const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};

const confirmModal = ref({
    isOpen: false,
    title: "",
    content: "",
    next: null,
});
const confirmRemoveOrder = (title, content, next) => {
    confirmModal.value.isOpen = true;
    confirmModal.value.title = title;
    confirmModal.value.content = content;
    confirmModal.value.next = next;
};
const HandleRemoveOrder = () => {
    console.log("確認刪除訂單");
};

//#region 運送狀態 shippingStatus
const shippingStatus = ref([
    { time: "2026-02-13 17:01", text: "買家取件成功" },
    { time: "2026-02-13 16:32", text: "包裹已配達買家取件門市" },
    { time: "2026-02-13 02:53", text: "包裹抵達理貨中心，處理中" },
    { time: "2026-02-12 20:31", text: "包裹送往理貨中心" },
    { time: "2026-02-12 15:49", text: "賣家已寄件成功" },
    { time: "2026-02-12 09:12", text: "賣家將於確認訂單後出貨" },
]);
//#endregion

//#region 互動區塊
const actionArea = ref([
    {
        text: "尚未付款，請儘快付款，如時間到未付款則取消訂單",
        buttons: [
            {
                color: "white",
                text: "取消訂單",
                action: () =>
                    confirmRemoveOrder(
                        "取消訂單確認",
                        "確定要取消訂單嗎? 操作一經確認後無法返回",
                        () => HandleRemoveOrder(),
                    ),
            },
            {
                color: "red",
                text: "去付款",
            },
        ],
    },
    { text: "已付款，等待賣家確認後發貨", buttons: [] },
]);
//#endregion

// 訂單週期
const orderStatus = ref([
    { title: "訂單已成立", time: "", icon: ShoppingBagIcon },
    { title: "付款確認", time: "", icon: CreditCardIcon },
    { title: "訂單已發貨", time: "", icon: TruckIcon },
    { title: "買家已收貨", time: "", icon: CheckBadgeIcon },
    { title: "訂單已完成", time: "", icon: StarIcon },
]);
const UpdateOrderStatus = () => {
    if (!orderData.value) return;
    orderData.value.status.forEach((s) => {
        orderStatus.value[s.status].time = s.status_time;
    });
};

const PhoneFormated = (number) => {
    if (!number) return;
    return number.replace(/(\d{1})(\d{3})(\d{3})(\d{3})/, "(+886) $2***$4");
};

// 訂單的詳情資料
const orderData = ref(null);

onMounted(async () => {
    try {
        const res = await axios.get(
            `/api/order/${route.params.id}`,
            httpHeaders,
        );
        orderData.value = res.data[0];
        console.log(orderData.value);
        UpdateOrderStatus();
    } catch (err) {
        console.log(err);
    }
});
</script>
