<template>
    <main class="col-span-1 md:col-span-9 p-6 md:p-16" v-if="auth.user">
        <header
            class="mb-8 md:mb-10 border-b border-gray-100 pb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4"
        >
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                    商場資料設定
                </h1>
                <p class="text-sm text-gray-400 mt-1">
                    管理您的商店公開資訊與營業時間
                </p>
            </div>
        </header>

        <div class="max-w-3xl space-y-10">
            <div
                class="flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8"
            >
                <label class="w-24 text-sm font-bold text-gray-500"
                    >商場圖片</label
                >
                <div class="flex items-center gap-6">
                    <input
                        type="file"
                        ref="fileInput"
                        class="hidden"
                        accept="image/*"
                        @change="OnAvatarChange"
                    />
                    <div class="relative group">
                        <img
                            :src="ShopImagePreview"
                            class="w-24 h-24 md:w-32 md:h-32 rounded-lg object-cover border-2 border-gray-100 shadow-sm"
                        />
                        <button
                            class="absolute bottom-[-10px] right-[-10px] bg-white shadow-md rounded-full p-2 border border-gray-100 hover:text-[#BF0000] transition-colors cursor-pointer"
                            @click="$refs.fileInput.click()"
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
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                            </svg>
                        </button>
                    </div>
                    <p class="text-xs text-gray-400">
                        推薦尺寸 800x800<br />支援 JPG, PNG
                    </p>
                </div>
            </div>

            <div class="space-y-6">
                <div
                    v-for="field in fields"
                    :key="field.key"
                    class="flex flex-col md:flex-row md:items-center gap-2 md:gap-8"
                >
                    <label class="w-24 text-sm font-bold text-gray-500">{{
                        field.label
                    }}</label>
                    <input
                        type="text"
                        v-model="form[field.key]"
                        class="flex-1 border-b border-gray-200 focus:border-[#BF0000] outline-none py-2 transition text-gray-800"
                        :placeholder="field.placeholder"
                    />
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-2 md:gap-8 pt-4">
                <label class="w-24 text-sm font-bold text-gray-500 shrink-0"
                    >營業時間</label
                >
                <div class="flex-1 bg-gray-50 rounded-lg p-4 md:p-6 space-y-4">
                    <div
                        v-for="(config, day) in form.businessHours"
                        :key="day"
                        class="flex items-center justify-between gap-4"
                    >
                        <span class="w-16 text-sm font-medium text-gray-600">{{
                            translateDay(day)
                        }}</span>
                        <div class="flex items-center gap-2">
                            <input
                                type="time"
                                v-model="config.open"
                                class="bg-white border border-gray-200 rounded px-2 py-1 text-sm outline-none focus:border-[#BF0000]"
                            />
                            <span class="text-gray-400">-</span>
                            <input
                                type="time"
                                v-model="config.close"
                                class="bg-white border border-gray-200 rounded px-2 py-1 text-sm outline-none focus:border-[#BF0000]"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-10 flex justify-center">
                <button
                    @click="HandleUpdateShop"
                    :disabled="isLoading"
                    class="w-full md:w-auto bg-[#BF0000] text-white px-16 py-4 rounded-sm font-bold hover:bg-[#990000] transition-all shadow-md active:scale-95 disabled:bg-gray-400 cursor-pointer"
                >
                    {{ isLoading ? "儲存中..." : "儲存所有變更" }}
                </button>
            </div>
        </div>

        <!-- 彈窗 -->
        <transition name="slide-down">
            <div
                v-if="showToast"
                class="fixed top-5 left-0 right-0 z-[100] flex justify-center pointer-events-none"
            >
                <div
                    class="bg-white border-l-4 border-green-500 shadow-2xl rounded-r-lg px-6 py-4 flex items-center gap-3 min-w-[300px]"
                >
                    <div class="bg-green-100 p-1.5 rounded-full">
                        <svg
                            class="w-5 h-5 text-green-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 13l4 4L19 7"
                            />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">更新成功</p>
                        <p class="text-xs text-gray-500">
                            商場設定已同步至資料庫
                        </p>
                    </div>
                </div>
            </div>
        </transition>
    </main>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from "vue";
import { AuthStore } from "../store/auth";
import axios from "axios";

const auth = AuthStore();
const isLoading = ref(false);

const shopData = ref(null);
// 不使用computed只會建立一次資料就不變更了，等資料回來就來不及了
const fields = computed(() => [
    {
        label: "商場名稱",
        key: "name",
        placeholder: shopData.value?.name || "請輸入商場名稱",
    },
    {
        label: "商場地址",
        key: "address",
        placeholder: shopData.value?.address
            ? shopData.value.address
            : "請輸入商場完整地址",
    },
]);
const form = reactive({
    name: "",
    address: "",
    businessHours: {
        monday: { open: "09:00", close: "21:00" },
        tuesday: { open: "09:00", close: "21:00" },
        wednesday: { open: "09:00", close: "21:00" },
        thursday: { open: "09:00", close: "21:00" },
        friday: { open: "09:00", close: "21:00" },
        saturday: { open: "09:00", close: "21:00" },
        sunday: { open: "09:00", close: "21:00" },
    },
});

const translateDay = (day) => {
    const mapping = {
        monday: "週一",
        tuesday: "週二",
        wednesday: "週三",
        thursday: "週四",
        friday: "週五",
        saturday: "週六",
        sunday: "週日",
    };
    return mapping[day];
};
const ShopImagePreview = computed(() => {
    if (previewUrl.value) return previewUrl.value;

    return shopData.value?.avatar
        ? `/storage/${shopData.value?.avatar}`
        : "/images/default-shop.png";
});

//#endregion 彈窗
const showToast = ref(false);
const RunToast = () => {
    showToast.value = true;
    setTimeout(() => {
        showToast.value = false;
    }, 1500);
};
//#endregion

// 取得初始資料
onMounted(async () => {
    try {
        const res = await axios.get("/api/shop/profile", {
            headers: { Authorization: `${auth.token_type} ${auth.token}` },
        });
        shopData.value = res.data;
        HandleBusinessHours();
    } catch (err) {
        console.error("載入失敗", err);
    }
});

const HandleBusinessHours = () => {
    if (shopData.value.businessHours)
        Object.assign(form.businessHours, shopData.value.businessHours);
};

//#region 圖片區塊
const previewUrl = ref(null);
const selectedFile = ref(null);
const OnAvatarChange = (e) => {
    const file = e.target.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) {
        alert("檔案過大(限2MB)");
        return;
    }
    selectedFile.value = file;
    previewUrl.value = URL.createObjectURL(file);
};
const ResetImageArea = () => {
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
    selectedFile.value = null;
};
//#endregion
const HandleUpdateShop = async () => {
    const formData = new FormData();
    // 確保有值且是一個檔案才塞進去formData
    if (selectedFile.value instanceof File)
        formData.append("avatar", selectedFile.value);
    formData.append("name", form.name);
    formData.append("address", form.address);
    formData.append("businessHours", JSON.stringify(form.businessHours));
    try {
        const res = await axios.post("/api/shop/profile/update", formData, {
            headers: { Authorization: `Bearer ${auth.token}` },
        });
        shopData.value = res.data;
        HandleBusinessHours();
        RunToast();
    } catch (err) {
        // console.log(err.response.data.errors.flat());
        if (err.response.status == 422)
            alert(err.response.data.message.split("。")[0]);
    } finally {
        ResetImageArea();
        form.name = "";
        form.address = "";
    }
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
input[type="time"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
}
/* 從上方滑入滑出的動畫 */
.slide-down-enter-active,
.slide-down-leave-active {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* 帶有一點彈跳感 */
}

.slide-down-enter-from,
.slide-down-leave-to {
    transform: translateY(-100%); /* 隱藏在畫面外上方 */
    opacity: 0;
}

.slide-down-enter-to,
.slide-down-leave-from {
    transform: translateY(0); /* 回到原位 */
    opacity: 1;
}
</style>
