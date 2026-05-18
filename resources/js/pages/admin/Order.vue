<template>
    <div class="bg-[#F2F2F2] min-h-screen w-full pb-10 font-sans text-[#333]">
        <div class="max-w-3xl mx-auto px-0 sm:px-4">
            <div
                class="rounded-sm bg-white p-3 border-b border-gray-100 sticky top-0 z-10 shadow-sm flex justify-between items-center text-sm"
            >
                <button
                    class="flex items-center gap-1 text-gray-600 hover:text-[#BF0000] cursor-pointer"
                    @click="router.back()"
                >
                    <ChevronLeftIcon class="w-5 h-5" />
                    <span>返回上一頁</span>
                </button>
                <div class="text-xs text-gray-500">
                    訂單編號：{{ orderData?.order_no }}
                </div>
            </div>

            <div class="rounded-t-sm bg-white mt-3 p-6 border border-gray-100">
                <!-- 進度條 -->
                <div
                    class="flex justify-between items-start mb-4 text-center text-xs text-gray-600 relative pb-6"
                    :class="
                        currentActionArea?.text !== '' ||
                        currentActionArea?.buttons.length > 0
                            ? 'border-b border-gray-200'
                            : ''
                    "
                >
                    <div
                        class="absolute top-4 left-0 right-0 h-0.5 bg-gray-200 z-0"
                    ></div>
                    <div
                        class="absolute top-4 left-0 h-0.5 bg-[#BF0000] z-0"
                        :style="{
                            width:
                                (orderData?.status.length /
                                    orderStatus.length) *
                                    100 +
                                '%',
                        }"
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
                <!-- 進度條 -->

                <!-- 互動區塊 -->
                <div
                    class="flex flex-col items-center gap-3 bg-white pt-2"
                    v-if="
                        currentActionArea?.text !== '' ||
                        currentActionArea?.buttons.length > 0
                    "
                >
                    <div
                        class="border-dotted border-gray-200 pt-4 pb-4 flex flex-col items-center gap-3"
                    >
                        <p class="text-sm text-gray-500">
                            {{ currentActionArea?.text }}
                        </p>
                        <div
                            class="flex flex-wrap gap-2 justify-center mt-2"
                            v-if="currentActionArea?.buttons?.length > 0"
                        >
                            <button
                                v-for="button in currentActionArea?.buttons"
                                :class="
                                    button.color === 'red'
                                        ? 'bg-[#BF0000] text-white px-6 py-2 text-sm font-bold shadow-sm hover:bg-[#A00000]'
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

            <!-- 物流資訊 -->
            <div
                v-if="orderData?.status?.length > 1"
                class="max-w-5xl mx-auto bg-white p-8 font-sans text-[#333] border border-gray-100 rounded-b-sm"
            >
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
                                {{
                                    orderData?.logistics_address?.receiver_name
                                }}
                            </p>
                            <p class="text-gray-500">
                                {{
                                    PhoneFormated(
                                        orderData?.logistics_address
                                            ?.receiver_phone,
                                    )
                                }}
                            </p>
                            <p class="leading-relaxed">
                                {{
                                    orderData?.logistics_address
                                        ?.receive_address
                                }}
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
                                v-for="(status, index) in logisticsStatus"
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
            <!-- 物流資訊 -->

            <!-- 地址區塊 -->
            <div
                class="max-w-4xl mx-auto p-4 bg-white text-sm"
                v-if="orderData?.status?.length < 2"
            >
                <!-- 頁面標題：樂天紅粗底線 -->
                <div
                    class="border-b-2 border-red-700 mb-8 flex items-baseline gap-4"
                >
                    <h2 class="text-lg font-bold text-gray-800 pb-2">
                        選擇收件資訊
                    </h2>
                    <span class="text-gray-400 text-xs"
                        >Step 02: Shipping & Payment</span
                    >
                </div>

                <div class="mb-10">
                    <div class="flex justify-between items-center mb-3">
                        <h3
                            class="font-bold text-base text-gray-700 flex items-center"
                        >
                            <span class="w-1 h-5 bg-red-700 mr-2"></span
                            >從地址簿選擇
                        </h3>
                        <div
                            @click="
                                router.push('/admin/buyer/shipping_address')
                            "
                            class="text-red-500 hover:text-red-700 text-xs border border-gray-300 px-2 py-1 rounded cursor-pointer"
                        >
                            管理地址簿
                        </div>
                    </div>

                    <div class="border-t border-gray-200">
                        <!-- 地址項目 -->
                        <label
                            v-for="(add, index) in fetchedShippingAddress"
                            class="flex items-start p-4 border-b border-gray-200 hover:bg-gray-50 cursor-pointer transition"
                        >
                            <input
                                @change="SelectedStore(index)"
                                type="radio"
                                name="saved_addr"
                                class="mt-1 mr-4 h-4 w-4 accent-red-700"
                            />
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span
                                        class="font-bold text-base text-gray-900"
                                        >{{ add.receiver_name }}</span
                                    >
                                    <span
                                        v-show="add.is_default"
                                        class="bg-red-100 text-red-700 text-xs px-2 py-0.5 font-bold"
                                        >預設</span
                                    >
                                </div>
                                <p class="text-gray-600">
                                    {{ PhoneFormated(add.receiver_phone) }}
                                </p>
                                <p class="text-gray-600">
                                    {{
                                        HanldeConvenienceStoreAddress(
                                            add.logistics_sub_type,
                                            add.store_name,
                                        )
                                    }}
                                </p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-sm">
                    <div class="bg-gray-50 p-4 border-b border-gray-200">
                        <h3 class="font-bold text-gray-700">
                            使用新收件資訊 / 門市
                        </h3>
                    </div>

                    <div class="p-6">
                        <div class="space-y-6">
                            <!-- 收件人姓名 -->
                            <div
                                class="flex flex-col md:flex-row md:items-center"
                            >
                                <label
                                    class="md:w-32 font-bold text-gray-700 mb-2 md:mb-0"
                                >
                                    收件人姓名
                                    <span class="text-red-600 text-xs"
                                        >必須</span
                                    >
                                </label>
                                <div class="flex-1">
                                    <input
                                        v-model="
                                            currentShippingAddress.receiver_name
                                        "
                                        type="text"
                                        placeholder="中文2~5個字 英文4~10個字"
                                        class="w-full md:w-64 border border-gray-300 p-2 focus:ring-1 focus:ring-red-700 focus:border-red-700 outline-none transition"
                                    />
                                </div>
                            </div>

                            <!-- 手機號碼 -->
                            <div
                                class="flex flex-col md:flex-row md:items-center"
                            >
                                <label
                                    class="md:w-32 font-bold text-gray-700 mb-2 md:mb-0"
                                >
                                    手機號碼
                                    <span class="text-red-600 text-xs"
                                        >必須</span
                                    >
                                </label>
                                <div class="flex-1">
                                    <input
                                        v-model="
                                            currentShippingAddress.receiver_phone
                                        "
                                        type="text"
                                        placeholder="09開頭 號碼為10個"
                                        class="w-full md:w-64 border border-gray-300 p-2 focus:ring-1 focus:ring-red-700 focus:border-red-700 outline-none transition"
                                    />
                                </div>
                            </div>

                            <!-- 選擇門市 -->
                            <div
                                class="flex flex-col md:flex-row md:items-start"
                            >
                                <label
                                    class="md:w-32 font-bold text-gray-700 mb-2 md:mb-0 flex items-center gap-1 pt-2"
                                >
                                    選擇門市
                                    <span
                                        class="bg-[#BF0000] text-white text-[10px] px-1.5 py-0.5 rounded-sm"
                                        >必須</span
                                    >
                                </label>

                                <div class="flex-1 flex flex-col gap-3">
                                    <!-- 門市類型按鈕 -->
                                    <div class="flex flex-wrap gap-2">
                                        <button
                                            v-for="store in storeTypes"
                                            :key="store.id"
                                            @click="
                                                currentShippingAddress.logistics_sub_type =
                                                    store.type
                                            "
                                            :class="[
                                                'px-6 py-2 text-sm font-bold transition-all rounded-full border-2 cursor-pointer',
                                                currentShippingAddress.logistics_sub_type ===
                                                store.type
                                                    ? 'border-[#BF0000] bg-[#BF0000] text-white'
                                                    : 'border-gray-200 bg-white text-gray-500 hover:border-gray-300',
                                            ]"
                                        >
                                            {{ store.name }}
                                        </button>
                                    </div>

                                    <!-- Input + 選取按鈕 -->
                                    <div
                                        class="flex flex-col sm:flex-row gap-2 items-stretch"
                                    >
                                        <div class="relative flex-1">
                                            <input
                                                type="text"
                                                readonly
                                                :placeholder="storeInfo"
                                                class="w-full h-full bg-[#F7F7F7] border border-gray-300 rounded-md p-3 pr-10 text-gray-800 text-sm focus:outline-none focus:border-[#BF0000]"
                                            />
                                            <span
                                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                                    />
                                                </svg>
                                            </span>
                                        </div>
                                        <button
                                            @click="openStoreMap()"
                                            class="w-full sm:w-24 bg-[#BF0000] hover:bg-[#A00000] text-white py-3 rounded-md font-bold transition-all flex-shrink-0 text-sm cursor-pointer"
                                        >
                                            選取門市
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 加入地址簿 -->
                        <div
                            class="mt-10 py-6 border-t border-dashed border-gray-300"
                        >
                            <label
                                class="flex items-center justify-center cursor-pointer group"
                            >
                                <input
                                    v-model="addToShippingAddress"
                                    type="checkbox"
                                    class="w-5 h-5 mr-3 accent-red-700"
                                />
                                <span
                                    class="text-gray-700 group-hover:text-red-700 transition"
                                    >將此地址加入我的地址簿並設為預設</span
                                >
                            </label>
                        </div>

                        <!-- 去付款 -->
                        <div class="flex justify-center mt-4">
                            <button
                                @click="HandlePayment()"
                                class="cursor-pointer w-full md:w-24 bg-[#BF0000] rounded-sm text-white text-sm py-2 font-bold shadow-sm hover:bg-[#960000] transition-colors tracking-widest"
                            >
                                去付款
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 地址區塊 -->

            <!-- 商品區塊 -->
            <div
                class="bg-white mt-3 border border-gray-200 overflow-hidden rounded-sm"
            >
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
            <OrderSuccess ref="orderSuccessRef" />

            <Toast ref="toast" />
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed, nextTick } from "vue";
import {
    ChevronLeftIcon,
    ShoppingBagIcon,
    CreditCardIcon,
    TruckIcon,
    CheckBadgeIcon,
    StarIcon,
    BuildingStorefrontIcon,
} from "@heroicons/vue/24/outline";
import axios from "axios";
import { AuthStore } from "../../store/auth";
import { useRoute } from "vue-router";
import ConfirmModel from "../../components/ConfirmModel.vue";
import OrderSuccess from "../../components/OrderSuccess.vue";
import Toast from "../../components/Toast.vue";
import router from "../../router/index";
import { faL } from "@fortawesome/free-solid-svg-icons";

const route = useRoute();
const auth = AuthStore();
const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};
const toast = ref(null);

const role = ref(null);

const confirmModal = ref({
    isOpen: false,
    title: "",
    content: "",
    next: null,
});
const HandleRemoveOrder = async () => {
    try {
        const res = await axios.delete(
            `/api/order/delete/${orderData.value.id}`,
            httpHeaders,
        );
        router.push(`/admin/orders/${route.params.role}`);
    } catch (err) {
        if (err.response.status == 422 || err.response.status == 404) {
            toast.value.Show(err.response.data, true);
            return;
        }
        if (err.response.data.message) {
            toast.value.Show(err.response.data.message, true);
        }
        toast.value.Show("取消訂單失敗", true);
        console.log(err.response.data);
    }
};

//#region 運送狀態
const logisticsStatus = ref([]);
//#endregion

const OpenConfirmWindow = (title, content, next) => {
    confirmModal.value.isOpen = true;
    confirmModal.value.title = title;
    confirmModal.value.content = content;
    confirmModal.value.next = next;
};

//#region 互動區塊
const actionArea = ref({
    buyer: [
        {
            text: "尚未付款，請儘快付款，如時間到未付款則取消訂單",
            buttons: [
                {
                    color: "white",
                    text: "取消訂單",
                    action: () =>
                        OpenConfirmWindow(
                            "取消訂單確認",
                            "確定要取消訂單嗎? 操作一經確認後無法返回",
                            () => HandleRemoveOrder(),
                        ),
                },
            ],
        },
        {
            text: "已付款，等待賣家確認後發貨",
            buttons: [
                {
                    color: "white",
                    text: "取消訂單",
                    action: () =>
                        OpenConfirmWindow(
                            "取消訂單確認",
                            "確定要取消訂單嗎? 操作一經確認後無法返回",
                            () => HandleRemoveOrder(),
                        ),
                },
            ],
        },
        {
            text: "",
            buttons: [],
        },
        {
            text: "",
            buttons: [],
        },
        {
            text: "請確認包裹是否收到，確認沒問題請完成訂單",
            buttons: [
                {
                    color: "red",
                    text: "完成訂單",
                    action: () => HandleFinishOrder(),
                },
            ],
        },
        {
            text: "",
            buttons: [],
        },
    ],
    seller: [
        {
            text: "等待買家付款",
            buttons: [
                {
                    color: "white",
                    text: "取消訂單",
                    action: () =>
                        OpenConfirmWindow(
                            "取消訂單確認",
                            "確定要取消訂單嗎? 操作一經確認後無法返回",
                            () => HandleRemoveOrder(),
                        ),
                },
            ],
        },
        {
            text: "買家已付款，請儘快發貨",
            buttons: [
                {
                    color: "white",
                    text: "取消訂單",
                    action: () =>
                        OpenConfirmWindow(
                            "取消訂單確認",
                            "確定要取消訂單嗎? 操作一經確認後無法返回",
                            () => HandleRemoveOrder(),
                        ),
                },
                {
                    color: "red",
                    text: "生成物流訂單",
                    action: () => HandleCreateLogisticsOrder(),
                },
            ],
        },
        {
            text: "",
            buttons: [
                {
                    color: "red",
                    text: "模擬綠界貨物抵達門市功能",
                    action: () => ArriveStore(),
                },
            ],
        },
        {
            text: "",
            buttons: [
                {
                    color: "red",
                    text: "模擬綠界買家已取貨功能",
                    action: () => Received(),
                },
            ],
        },
        {
            text: "",
            buttons: [],
        },
        {
            text: "",
            buttons: [],
        },
    ],
});

//#region 付款
const ShippingAddressAllFilled = () => {
    const add = currentShippingAddress.value;
    let allFilled = true;
    let errorMsg = "";
    if (add.receiver_name.trim() === "") errorMsg = "請輸入收件人姓名";
    else if (add.receiver_phone.trim() === "")
        errorMsg = "請輸入收件人手機號碼";
    else if (
        add.logistics_sub_type.trim() === "" ||
        add.store_name.trim() === ""
    )
        errorMsg = "尚未選取門市";

    if (errorMsg !== "") {
        toast.value.Show(errorMsg, true);
        allFilled = false;
    }

    return allFilled;
};
const HandlePayment = async () => {
    try {
        if (!ShippingAddressAllFilled()) return;

        if (addToShippingAddress.value) {
            // 將地址加入地址簿
            currentShippingAddress.value.is_default = true;
            await axios.post(
                "/api/shipping-address",
                currentShippingAddress.value,
                httpHeaders,
            );
        }

        //將地址整合
        const address = HanldeConvenienceStoreAddress(
            currentShippingAddress.value.logistics_sub_type,
            currentShippingAddress.value.store_name,
        );
        currentShippingAddress.value.receive_address = address;
        const res = await axios.post(
            "/api/order/payment",
            {
                order_id: orderData.value.id,
                shipping_address: JSON.stringify(currentShippingAddress.value),
            },
            httpHeaders,
        );
        // 綠界回傳的表單塞進div
        const div = document.createElement("div");
        div.innerHTML = res.data.form;
        document.body.appendChild(div);

        // 自動submit並跳轉到綠界付款頁面
        const form = div.querySelector("form");
        form?.submit();
    } catch (err) {
        if (err.response?.status == 422) {
            toast.value.Show(err.response.data.message.split("。")[0], true);
            return;
        }
        console.log(err);
        toast.value.Show("付款發生錯誤，請稍後再試", true);
    }
};
//#endregion

const storeTypes = [
    { type: "UNIMART", name: "7-11" },
    { type: "FAMI", name: "全家" },
    { type: "HILIFE", name: "萊爾富" },
];

//#region 綠界
// 建立物流訂單
const HandleCreateLogisticsOrder = async () => {
    try {
        const res = await axios.post(
            "/api/logistics/create",
            { order_id: orderData.value.id },
            httpHeaders,
        );
        toast.value.Show("物流訂單建立成功");
        await FetchOrderData();
    } catch (err) {
        console.log(err.response.data);
        if (err.response.status == 400) {
            toast.value.Show(err.response.data, true);
            return;
        }
        toast.value.Show("建立失敗", true);
    }
};
// 包裹已取貨
const Received = async () => {
    try {
        await axios.get(`/api/order/received/${orderData.value.id}`);
        window.location.reload();
    } catch (err) {
        console.log(err);
    }
};
// 包裹已到達商店
const ArriveStore = async () => {
    try {
        await axios.get(`/api/order/arrive_store/${orderData.value.id}`);
        window.location.reload();
    } catch (err) {
        console.log(err);
    }
};
// 選擇門市
const openStoreMap = async () => {
    try {
        localStorage.setItem(
            "shipping_address_form_cache",
            JSON.stringify(currentShippingAddress.value),
        );
        const token = Date.now().toString();
        const { data } = await axios.post(
            "/api/logistics/store-map",
            {
                logistics_sub_type:
                    currentShippingAddress.value.logistics_sub_type,
                token: token,
                path: route.path,
            },
            httpHeaders,
        );

        // 建立一個div在記憶體
        const div = document.createElement("div");
        // 將得到的表格塞進去
        div.innerHTML = data.form;
        // 將div掛載到body上
        document.body.appendChild(div);
        // 獲取div中的form
        const mapForm = div.querySelector("form");
        mapForm.submit();
    } catch (err) {
        console.log(err);
    }
};
// 選擇門市callback處理
const fetchSelectedStore = async (token) => {
    try {
        const res = await axios.get(
            `/api/logistics/selected-store?token=${token}`,
        );
        if (res.data.store_id) {
            // 先把儲存在localstorage的form丟回來
            const originalForm = localStorage.getItem(
                "shipping_address_form_cache",
            );
            if (originalForm) {
                currentShippingAddress.value = JSON.parse(originalForm);
                localStorage.removeItem("shipping_address_form_cache");
            }

            currentShippingAddress.value.store_id = res.data.store_id;
            currentShippingAddress.value.store_name = res.data.store_name;
            // 移除網址列上的token避免重整後在執行一次
            // window.history.replaceState：可以修改網址而不觸發重新整理
            // 參數1：要儲存的對象(通常為空) 參數2：更改瀏覽器分頁標籤上的文字（大部分瀏覽器目前會忽略）參數3：新的網址路徑
            window.history.replaceState({}, "", window.location.pathname);
        }
    } catch (err) {
        toast.value.Show("抓取門市資料失敗", true);
    }
};
//#endregion

const currentActionArea = computed(() => {
    if (!orderData.value) return null;
    if (!role.value) return null;
    const area =
        role.value === "buyer"
            ? actionArea.value.buyer
            : actionArea.value.seller;
    return area[orderData.value?.status.length - 1];
});
//#endregion

//#region 訂單狀態
const orderStatus = ref([
    { title: "訂單已成立", time: "", icon: ShoppingBagIcon },
    { title: "付款確認", time: "", icon: CreditCardIcon },
    { title: "包裹已發貨", time: "", icon: TruckIcon },
    { title: "包裹抵達門市", time: "", icon: BuildingStorefrontIcon },
    { title: "買家已收貨", time: "", icon: CheckBadgeIcon },
    { title: "訂單完成", time: "", icon: StarIcon },
]);
const UpdateOrderStatus = () => {
    if (!orderData.value) return;
    orderData.value.status.forEach((s) => {
        orderStatus.value[s.status].time = s.status_time;
    });
};
//#endregion

const PhoneFormated = (number) => {
    if (!number) return;
    return number.replace(/(\d{1})(\d{3})(\d{3})(\d{3})/, "(+886) $2***$4");
};

const HandleFinishOrder = async () => {
    try {
        await axios.post(
            "/api/order/finish",
            { order_id: orderData.value.id },
            httpHeaders,
        );
        toast.value.Show("訂單已完成");
        await FetchOrderData();
    } catch (err) {
        console.log(err.response);
    }
};

const orderData = ref(null);

const orderSuccessRef = ref(null);
onMounted(async () => {
    try {
        role.value = route.params?.role;
        await FetchOrderData();
        UpdateOrderStatus();
        FetchShippingAddress();
        //綠界付款成功介面
        await HandleOrderSuccess();
        // 綠界選擇門市callback處理
        const urlParams = new URLSearchParams(window.location.search);
        const token = urlParams.get("token");
        if (token) {
            fetchSelectedStore(token);
        }
    } catch (err) {
        if (err.response.status === 404) {
            router.push("/");
        }
        console.log(err);
    }
});
const HandleOrderSuccess = async () => {
    if (route.query.from_ecpay) {
        await nextTick(); // 等待至DOM掛載完
        orderSuccessRef.value?.Show(
            route.query.rtn_code === "1",
            route.query.order_no,
            Number(route.query.price).toLocaleString(),
            route.query.rtn_msg,
            6000,
        );
        const ar = route.path.split("?order_no");
        router.push(ar);
    }
};
const FetchOrderData = async () => {
    try {
        const res = await axios.get(
            `/api/order/${route.params?.id}`,
            httpHeaders,
        );
        orderData.value = res.data;
        const status = res.data.logistics_statuses;
        logisticsStatus.value = [];
        status.forEach((s) => {
            logisticsStatus.value.unshift({
                time: s.created_at,
                text: s.status_msg,
            });
        });
        console.log(orderData.value);
    } catch (err) {
        console.log(err);
    }
};

//#region 收件資訊管理
const fetchedShippingAddress = ref(null);
const currentShippingAddress = ref({
    receiver_name: "",
    receiver_phone: "",
    logistics_sub_type: "",
    store_id: 0,
    store_name: "",
});
const addToShippingAddress = ref(false);
const storeInfo = computed(() => {
    return HanldeConvenienceStoreAddress(
        currentShippingAddress.value.logistics_sub_type,
        currentShippingAddress.value.store_name,
    );
});
const SelectedStore = (storeInfoIndex) => {
    AssignExisting(
        currentShippingAddress.value,
        fetchedShippingAddress.value[storeInfoIndex],
    );
};
// 只更新既有欄位
const AssignExisting = (target, source) => {
    Object.keys(target).forEach((key) => {
        if (Object.prototype.hasOwnProperty.call(source, key)) {
            target[key] = source[key];
        }
    });
};
const HanldeConvenienceStoreAddress = (type, name) => {
    if (type === "" || name === "") return "請點選右側按鈕選擇超商";
    const map = { UNIMART: "7-11", FAMI: "全家", HILIFE: "萊爾富" };
    const storeName = map[type] ?? type;
    return `${storeName} ${name}`;
};
const FetchShippingAddress = async () => {
    try {
        const res = await axios.get("/api/shipping-address", httpHeaders);
        fetchedShippingAddress.value = res.data;
    } catch (err) {
        console.log(err.response);
    }
};
//#endregion
</script>

<style>
/* 樂天專屬細節：自定義 Radio 顏色 */
input[type="radio"]:checked {
    border-color: #bf0000;
}
</style>
