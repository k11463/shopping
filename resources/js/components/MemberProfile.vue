<template>
    <main class="col-span-1 md:col-span-9 p-6 md:p-16" v-if="auth.user">
        <header
            class="mb-8 md:mb-10 border-b border-gray-100 pb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4"
        >
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                    基本資料設定
                </h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <span
                    v-for="role in auth.user.roles"
                    :key="role.id"
                    class="px-3 py-1 rounded-full bg-[#F5F5F5] border border-gray-300 text-gray-700 text-[10px] md:text-xs uppercase font-bold tracking-widest shadow-sm"
                >
                    {{ role.display_name }}
                </span>
            </div>
        </header>

        <div class="max-w-2xl space-y-6 md:space-y-8">
            <div
                class="flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8 mb-8 md:mb-12"
            >
                <label class="w-24 text-sm font-bold text-gray-500"
                    >個人頭像</label
                >
                <div class="flex items-center gap-6">
                    <input
                        type="file"
                        ref="fileInput"
                        class="hidden"
                        accept="image/*"
                        @click="$event.target.value = null"
                        @change="OnAvatarChange"
                    />
                    <div class="relative group">
                        <img
                            :src="
                                auth?.user?.avatar
                                    ? `/storage/${auth.user.avatar}`
                                    : '/images/default-avatar.png'
                            "
                            class="w-20 h-20 md:w-24 md:h-24 rounded-full object-cover border-2 border-gray-100 shadow-sm"
                            alt="User Avatar"
                        />
                        <button
                            class="absolute bottom-0 right-0 bg-white shadow-md rounded-full p-2 border border-gray-100 hover:text-[#BF0000] transition-colors cursor-pointer"
                            @click="$refs.fileInput.click()"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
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
                        推薦尺寸 512x512<br />JPEG、PNG 或 JPG
                    </p>
                </div>
            </div>

            <div
                v-for="field in [
                    {
                        label: '會員名稱',
                        key: 'nick_name',
                        type: 'text',
                        placeholder: auth?.user?.nick_name,
                    },
                    {
                        label: '真實姓名',
                        key: 'name',
                        type: 'text',
                        placeholder: auth?.user?.name || '請輸入您的真實姓名',
                    },
                    {
                        label: '收貨地址',
                        key: 'address',
                        type: 'text',
                        placeholder:
                            auth?.user?.address || '請輸入常用收貨地址',
                    },
                ]"
                :key="field.key"
                class="flex flex-col md:flex-row md:items-center gap-2 md:gap-8"
            >
                <label class="w-24 text-sm font-bold text-gray-500">{{
                    field.label
                }}</label>
                <input
                    :type="field.type"
                    v-model="form[field.key]"
                    class="flex-1 border-b border-gray-200 focus:border-[#BF0000] outline-none py-2 transition text-gray-800"
                    :placeholder="field.placeholder"
                />
            </div>

            <div
                class="flex flex-col md:flex-row md:items-center gap-2 md:gap-8"
            >
                <label class="w-24 text-sm font-bold text-gray-500"
                    >電子信箱</label
                >
                <div
                    class="flex-1 flex justify-between items-center py-2 text-gray-400 border-b border-gray-50 md:border-none"
                >
                    <span class="truncate mr-2">{{ auth.user.email }}</span>
                    <button
                        @click="OpenAuthModal('email')"
                        class="shrink-0 px-3 py-1 border border-[#BF0000] text-[#BF0000] text-xs font-bold rounded-sm hover:bg-[#BF0000] hover:text-white transition-all shadow-sm active:scale-95"
                    >
                        更改信箱
                    </button>
                </div>
            </div>

            <div
                class="flex flex-col md:flex-row md:items-center gap-2 md:gap-8"
            >
                <label class="w-24 text-sm font-bold text-gray-500"
                    >手機號碼</label
                >
                <div
                    class="flex-1 flex justify-between items-center py-2 text-gray-400 border-b border-gray-50 md:border-none"
                >
                    <span>{{ auth.user?.phone || "尚未驗證手機" }}</span>
                    <button
                        @click="OpenAuthModal('phone')"
                        class="shrink-0 px-3 py-1 border border-[#BF0000] text-[#BF0000] text-xs font-bold rounded-sm hover:bg-[#BF0000] hover:text-white transition-all shadow-sm active:scale-95"
                    >
                        更改手機
                    </button>
                </div>
            </div>

            <div class="pt-6 md:pt-10 flex justify-center">
                <button
                    @click="HandleUpdateProfile"
                    class="w-full md:w-auto bg-[#BF0000] text-white px-12 py-4 md:py-3 rounded-sm font-bold hover:bg-[#990000] transition-all shadow-md active:scale-95 cursor-pointer"
                >
                    儲存所有變更
                </button>
            </div>
        </div>

        <!-- 信箱、手機驗證Modal -->
        <Transition name="fade">
            <div
                v-show="isModalOpen"
                class="fixed inset-0 z-[200] flex items-center justify-center p-4"
            >
                <div
                    class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                    @click="CloseActiveModal"
                ></div>

                <div
                    class="relative w-full max-w-md bg-white rounded-lg shadow-2xl p-6 md:p-8 overflow-y-auto max-h-[90vh]"
                >
                    <!-- 信箱、手機驗證Modal Step 1 -->
                    <div v-if="modalStep === 1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            {{ modalConfig[modalType].title }}
                        </h3>
                        <p class="text-sm text-gray-400 mb-6">
                            {{ modalConfig[modalType].desc }}
                        </p>

                        <div class="relative">
                            <span
                                v-if="modalType === 'phone'"
                                class="absolute left-0 top-3 text-gray-400 font-medium"
                                >+886</span
                            >
                            <input
                                :type="modalType === 'email' ? 'email' : 'tel'"
                                v-model="userInput"
                                :placeholder="
                                    modalConfig[modalType].placeholder
                                "
                                :class="[
                                    'w-full border-b-2 border-gray-100 focus:border-[#BF0000] outline-none py-3 transition text-lg tracking-wide',
                                    modalType === 'phone' ? 'pl-12' : '',
                                ]"
                            />
                        </div>

                        <div class="flex gap-3 pt-8">
                            <button
                                @click="CloseActiveModal"
                                class="flex-1 py-3 text-gray-400 font-bold hover:bg-gray-50 transition cursor-pointer"
                            >
                                取消
                            </button>
                            <button
                                @click="HandleSendVerification"
                                :disabled="isLoading"
                                class="flex-1 py-3 bg-[#BF0000] text-white rounded-sm font-bold shadow-lg hover:bg-[#990000] active:scale-95 disabled:opacity-50 cursor-pointer"
                            >
                                {{ isLoading ? "發送中..." : "獲取驗證碼" }}
                            </button>
                        </div>
                    </div>

                    <!-- 信箱、手機驗證Modal Step 2 -->
                    <div v-if="modalStep === 2">
                        <button
                            @click="modalStep = 1"
                            class="text-gray-400 hover:text-[#BF0000] text-sm mb-4 flex items-center gap-1 cursor-pointer"
                        >
                            ← 返回修改
                        </button>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            輸入驗證碼
                        </h3>
                        <p class="text-sm text-gray-400 mb-6">
                            驗證碼已寄至
                            <span class="text-gray-800 font-medium">{{
                                userInput
                            }}</span>
                        </p>

                        <input
                            type="text"
                            v-model="verificationCode"
                            maxlength="6"
                            placeholder="000000"
                            class="w-full text-center tracking-[0.5em] md:tracking-[1em] text-2xl font-mono border-2 border-gray-100 rounded-md py-4 focus:border-[#BF0000] outline-none transition"
                        />

                        <div class="mt-6 text-center">
                            <button
                                @click="HandleResendCode"
                                :disabled="resendCountdown > 0 || isLoading"
                                class="px-4 py-2 text-xs md:text-sm font-medium transition-all rounded-full border border-gray-200 disabled:text-gray-400"
                            >
                                {{
                                    resendCountdown > 0
                                        ? `重新發送 (${resendCountdown}s)`
                                        : "重新發送驗證碼"
                                }}
                            </button>
                        </div>

                        <div class="pt-8">
                            <button
                                @click="HandleSubmitVerify"
                                :disabled="
                                    isLoading || verificationCode.length < 6
                                "
                                class="w-full py-4 bg-gray-800 text-white rounded-sm font-bold shadow-xl hover:bg-black active:scale-95 disabled:bg-gray-300 cursor-pointer"
                            >
                                {{ isLoading ? "驗證中..." : "立即驗證" }}
                            </button>
                        </div>
                    </div>

                    <!-- 信箱、手機驗證Modal Step 3 -->
                    <div v-if="modalStep === 3" class="text-center py-6">
                        <div
                            class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-10 w-10"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="3"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">
                            驗證成功
                        </h3>
                        <p class="text-gray-400 mb-8">
                            {{ modalConfig[modalType].successMsg }}
                        </p>
                        <button
                            @click="CloseActiveModal"
                            class="w-full py-4 bg-[#BF0000] text-white rounded-sm font-bold shadow-xl hover:bg-[#990000] cursor-pointer"
                        >
                            太棒了
                        </button>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- 頭像預覽用 -->
        <Transition name="fade">
            <div
                v-if="isPreviewModalOpen"
                class="fixed inset-0 z-[300] flex items-center justify-center p-4"
            >
                <div
                    class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                    @click="CancelPreview"
                ></div>

                <div
                    class="relative w-full max-w-sm bg-white rounded-lg shadow-2xl p-6 text-center"
                >
                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        預覽新頭像
                    </h3>

                    <div class="flex justify-center mb-6">
                        <img
                            :src="previewUrl"
                            class="w-40 h-40 rounded-full object-cover border-4 border-gray-50 shadow-inner"
                        />
                    </div>

                    <div class="flex gap-3">
                        <button
                            @click="CancelPreview"
                            class="flex-1 py-3 text-gray-500 font-medium hover:bg-gray-50 transition cursor-pointer"
                        >
                            取消
                        </button>
                        <button
                            @click="HandleUploadAvatar"
                            :disabled="isLoading"
                            class="flex-1 py-3 bg-[#BF0000] text-white rounded-sm font-bold shadow-lg hover:bg-[#990000] disabled:opacity-50 cursor-pointer"
                        >
                            {{ isLoading ? "上傳中..." : "確認更換" }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </main>
</template>

<script setup>
import { ref, reactive, onMounted, useAttrs } from "vue";
import { AuthStore } from "../store/auth";
import axios from "axios";

const auth = AuthStore();

//#region 更新電話、手機等會用到modal的資料
const isModalOpen = ref(false);
const modalType = ref("email");
const userInput = ref("");
const modalStep = ref(1); // 1: 輸入新信箱, 2:輸入驗證碼 3:修改成功
const isLoading = ref(false);
const verificationCode = ref("");
const resendCountdown = ref(0);

const modalConfig = {
    email: {
        title: "修改電子信箱",
        desc: "我們會發送 6 位數驗證碼至您的新信箱。",
        placeholder: "example@mail.com",
        successMsg: "您的電子信箱已成功更新。",
        type: "信箱",
    },
    phone: {
        title: "驗證手機號碼",
        desc: "為了您的帳戶安全，我們將發送簡訊驗證碼。",
        placeholder: "912345678",
        successMsg: "您的手機號碼已驗證成功。",
        type: "手機",
    },
};

const OpenAuthModal = (type) => {
    modalType.value = type;
    userInput.value = type === "email" ? auth.user.email : auth.user.phone;
    modalStep.value = 1;
    verificationCode.value = "";
    isModalOpen.value = true;
};

const CloseActiveModal = () => {
    isModalOpen.value = false;
};

const HandleSendVerification = async () => {
    if (!userInput.value) {
        alert(`請輸入${modalConfig[modalType.value].type}`);
        return;
    }
    try {
        await axios.post("/api/send-code", {
            type: modalType.value,
            key: userInput.value,
        });
        modalStep.value = 2; // 發送成功，跳轉到輸入驗證碼
    } catch (err) {
        console.log(err);
        alert(Object.values(err.response.data.errors).flat().join(" "));
    } finally {
        isLoading.value = false;
    }
};

const HandleSubmitVerify = async () => {
    isLoading.value = true;
    try {
        if (!verificationCode.value) {
            alert("請輸入驗證碼");
            return;
        }
        const res = await axios.post(
            "/api/update_email_or_phone",
            {
                code: verificationCode.value,
                type: modalType.value,
                key: userInput.value,
            },
            {
                headers: { Authorization: `Bearer ${auth.token}` },
            },
        );
        auth.UpdateUser(res.data.user);
        modalStep.value = 3;
    } catch (err) {
        console.log(err.response.errors);
        // alert("驗證碼錯誤或已過期");
    } finally {
        isLoading.value = false;
    }
};

const HandleResendCode = async () => {
    if (resendCountdown.value > 0 || isLoading.value) return;

    isLoading.value = true;

    try {
        await HandleSendVerification();
        resendCountdown.value = 60;
        const timer = setInterval(() => {
            resendCountdown.value--;
            if (resendCountdown.value <= 0) {
                clearInterval(timer);
            }
        }, 1000);
    } catch (error) {
        console.error("發送失敗", error);
    } finally {
        isLoading.value = false;
    }
};

//#endregion

//#region 更新圖片
const isPreviewModalOpen = ref(false);
const previewUrl = ref(null);
const selectedFile = ref(null);
// const isAvatarUploadLoading = ref(false);

const OnAvatarChange = (e) => {
    const file = e.target.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        alert("檔案過大，請選擇2MB以下的圖片");
        return;
    }

    selectedFile.value = file;
    // 建立臨時預覽連結
    previewUrl.value = URL.createObjectURL(file);
    isPreviewModalOpen.value = true;
};

const CancelPreview = () => {
    isPreviewModalOpen.value = false;

    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);

    selectedFile.value = null;
    previewUrl.value = null;
};

const HandleUploadAvatar = async () => {
    if (!selectedFile.value) return;

    const formData = new FormData();
    formData.append("avatar", selectedFile.value);
    isLoading.value = true;

    try {
        const res = await axios.post("/api/update_avatar", formData, {
            headers: {
                Authorization: `${auth?.token_type} ${auth?.token}`,
            },
        });
        auth.UpdateUser(res.data.user);
        console.log(`成功\n${res.data.user}`);
        CancelPreview();
    } catch (err) {
        console.log(err);
    } finally {
        isLoading.value = false;
    }
};
//#endregion

//#region 更新其他資料
const form = reactive({
    nick_name: "",
    name: "",
    address: "",
});

const HandleUpdateProfile = async () => {
    try {
        await axios.post("/api/update_profile", form, {
            headers: {
                Authorization: `${auth.token_type} ${auth.token}`,
            },
        });
        window.location.reload();
    } catch (err) {
        console.log(Object.values(err.response.data.errors).flat().join(" "));
        alert(Object.values(err.response.data.errors).flat().join(" "));
    }
};
//#endregion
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
</style>
