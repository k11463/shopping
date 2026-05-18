<template>
    <div class="bg-[#F4F4F4] min-h-screen w-full pb-10 font-sans text-[#333]">
        <div class="bg-white/80 backdrop-blur-md sticky top-0 z-20">
            <div class="max-w-2xl mx-auto px-4 h-16 flex items-center">
                <div class="flex-1 text-center">
                    <h1
                        class="text-lg font-black tracking-[0.2em] text-gray-900"
                    >
                        常用取貨地址
                    </h1>
                </div>
            </div>
        </div>

        <div class="max-w-2xl mx-auto px-0 sm:px-4 mt-3 space-y-3">
            <!-- 地址列表 -->
            <div
                v-for="addr in addresses"
                :key="addr.id"
                class="bg-white border-y sm:border border-gray-200 px-4 py-4 flex justify-between items-center"
                :class="addr.is_default ? 'border-l-4 border-l-[#BF0000]' : ''"
            >
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold">{{
                            addr.receiver_name
                        }}</span>
                        <span class="text-xs text-gray-400">{{
                            PhoneFormated(addr.receiver_phone)
                        }}</span>
                        <span
                            v-if="addr.is_default"
                            class="text-[10px] bg-[#BF0000] text-white px-2 py-0.5 font-bold"
                        >
                            預設
                        </span>
                    </div>
                    <p class="text-sm text-gray-500">
                        {{
                            LogisticsStoreInfo(
                                addr.logistics_sub_type,
                                addr.store_name,
                            )
                        }}
                    </p>
                </div>

                <div class="flex gap-3">
                    <button
                        v-if="!addr.is_default"
                        @click="setDefault(addr.id)"
                        class="text-xs text-gray-500 hover:text-[#BF0000] cursor-pointer"
                    >
                        設為預設
                    </button>
                    <button
                        @click="deleteAddress(addr.id)"
                        class="text-xs text-red-400 hover:text-red-600 cursor-pointer"
                    >
                        刪除
                    </button>
                </div>
            </div>

            <!-- 空狀態 -->
            <div
                v-if="addresses.length === 0"
                class="bg-white border-y sm:border border-gray-200 px-4 py-10 text-center text-gray-400 text-sm"
            >
                尚未設定任何取貨地址
            </div>

            <!-- 新增地址 -->
            <div class="bg-white border-y sm:border border-gray-200 px-4 py-5">
                <h2 class="text-sm font-bold mb-4">新增取貨地址</h2>

                <div class="space-y-3">
                    <input
                        v-model="form.receiver_name"
                        placeholder="收件人姓名 (中文2~5個字 英文4~10個字)"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-[#BF0000]"
                    />
                    <input
                        v-model="form.receiver_phone"
                        placeholder="收件人電話 (09開頭 號碼為10碼)"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-[#BF0000]"
                    />

                    <!-- 選擇超商 -->
                    <div class="flex gap-2">
                        <button
                            v-for="store in storeTypes"
                            :key="store.type"
                            @click="openStoreMap(store.type)"
                            class="flex-1 border border-gray-300 py-2 text-sm hover:bg-gray-50 cursor-pointer"
                            :class="
                                form.logistics_sub_type === store.type
                                    ? 'border-[#BF0000] text-[#BF0000]'
                                    : ''
                            "
                        >
                            {{ store.name }}
                        </button>
                    </div>

                    <!-- 已選門市 -->
                    <div
                        v-if="form.store_id"
                        class="p-3 bg-green-50 border border-green-200 text-sm text-green-700"
                    >
                        已選擇：{{
                            LogisticsStoreInfo(
                                form.logistics_sub_type,
                                form.store_name,
                            )
                        }}
                    </div>

                    <label
                        class="flex items-center gap-2 text-sm cursor-pointer select-none"
                    >
                        <input
                            type="checkbox"
                            v-model="form.is_default"
                            class="accent-[#BF0000]"
                        />
                        設為預設取貨地址
                    </label>

                    <button
                        @click="saveAddress"
                        :disabled="
                            !form.store_id ||
                            !form.receiver_name ||
                            !form.receiver_phone
                        "
                        class="w-full bg-[#BF0000] text-white py-2.5 text-sm font-bold hover:bg-[#A00000] disabled:bg-gray-300 cursor-pointer transition-colors"
                    >
                        儲存地址
                    </button>
                </div>
            </div>
        </div>

        <Toast ref="toast" />
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from "vue";
import axios from "axios";
import { AuthStore } from "../../store/auth";
import Toast from "../../components/Toast.vue";
import { dayOrDaysToDate } from "element-plus";
import { useRoute } from "vue-router";

const route = useRoute();
const auth = AuthStore();
const httpHeaders = {
    headers: { Authorization: `${auth.token_type} ${auth.token}` },
};

const toast = ref(null);
const addresses = ref([]);
const form = ref({
    receiver_name: "",
    receiver_phone: "",
    logistics_sub_type: "",
    store_id: "",
    store_name: "",
    is_default: false,
});

const storeTypes = [
    { type: "UNIMART", name: "7-11" },
    { type: "FAMI", name: "全家" },
    { type: "HILIFE", name: "萊爾富" },
];

const LogisticsStoreInfo = (type, name) => {
    const map = { UNIMART: "7-11", FAMI: "全家", HILIFE: "萊爾富" };
    const storeName = map[type] ?? type;
    return `${storeName} ${name}`;
};

const loadAddresses = async () => {
    try {
        const { data } = await axios.get("/api/shipping-address", httpHeaders);
        addresses.value = data;
    } catch (err) {
        console.log(err);
    }
};

const openStoreMap = async (logisticsSubType) => {
    try {
        form.value.logistics_sub_type = logisticsSubType;
        localStorage.setItem(
            "shipping_address_form_cache",
            JSON.stringify(form.value),
        );
        const token = Date.now().toString();
        const { data } = await axios.post(
            "/api/logistics/store-map",
            {
                logistics_sub_type: logisticsSubType,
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

const saveAddress = async () => {
    try {
        await axios.post("/api/shipping-address", form.value, httpHeaders);
        toast.value.Show("地址已儲存");
        form.value = {
            receiver_name: "",
            receiver_phone: "",
            logistics_sub_type: "",
            store_id: "",
            store_name: "",
            is_default: false,
        };
        await loadAddresses();
    } catch (err) {
        if (err.response.status == 422) {
            toast.value.Show(err.response.data.message.split("。")[0], true);
            return;
        }
        console.log(err.response);
        toast.value.Show("儲存失敗", true);
    }
};

const setDefault = async (id) => {
    try {
        await axios.patch(
            `/api/shipping-address/${id}/default`,
            {},
            httpHeaders,
        );
        toast.value.Show("已設為預設");
        await loadAddresses();
    } catch (err) {
        toast.value.Show("設定失敗", true);
    }
};

const deleteAddress = async (id) => {
    try {
        await axios.delete(`/api/shipping-address/${id}`, httpHeaders);
        toast.value.Show("地址已刪除");
        await loadAddresses();
    } catch (err) {
        toast.value.Show("刪除失敗", true);
    }
};

const PhoneFormated = (number) => {
    if (!number) return;
    return number.replace(/(\d{1})(\d{3})(\d{3})(\d{3})/, "(+886) $2***$4");
};

onMounted(() => {
    loadAddresses();

    //#region  檢查選完門市後綠界回傳的值
    // window.location.search：獲取網址列?後的字串
    // new URLSearchParams()：將取得的字串轉成key value pairs
    const urlParams = new URLSearchParams(window.location.search);
    const token = urlParams.get("token");
    if (token) {
        fetchSelectedStore(token);
    }
    //#endregion
});

// cache撈取門市資料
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
                form.value = JSON.parse(originalForm);
                localStorage.removeItem("shipping_address_form_cache");
            }

            form.value.store_id = res.data.store_id;
            form.value.store_name = res.data.store_name;
            // 移除網址列上的token避免重整後在執行一次
            // window.history.replaceState：可以修改網址而不觸發重新整理
            // 參數1：要儲存的對象(通常為空) 參數2：更改瀏覽器分頁標籤上的文字（大部分瀏覽器目前會忽略）參數3：新的網址路徑
            window.history.replaceState({}, "", window.location.pathname);
        }
    } catch (err) {
        toast.value.Show("抓取門市資料失敗", true);
    }
};
</script>
