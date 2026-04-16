<template>
    <main class="col-span-1 md:col-span-9 p-4 md:p-16">
        <header
            class="mb-6 md:mb-10 border-b border-gray-100 pb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4"
        >
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                    商品管理
                </h1>
                <p class="text-xs text-gray-400 mt-2">
                    管理您在商城中刊登的所有商品資訊與庫存狀態
                </p>
            </div>
            <router-link to="/admin/product/create" class="w-full md:w-auto">
                <button
                    class="w-full md:w-auto bg-[#BF0000] text-white px-6 py-3 md:py-2 rounded-sm font-bold hover:bg-[#990000] transition-all shadow-md active:scale-95 cursor-pointer flex justify-center items-center gap-2"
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
                            d="M12 4v16m8-8H4"
                        />
                    </svg>
                    刊登新商品
                </button>
            </router-link>
        </header>

        <div
            class="bg-white border border-gray-100 shadow-sm rounded-sm overflow-hidden"
        >
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full border-collapse table-fixed">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th
                                class="w-[15%] px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center"
                            >
                                圖片
                            </th>
                            <th
                                class="w-[40%] px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-left"
                            >
                                商品資訊
                            </th>
                            <th
                                class="w-[20%] px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center"
                            >
                                價格
                            </th>
                            <th
                                class="w-[10%] px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center"
                            >
                                庫存
                            </th>
                            <th
                                class="w-[15%] px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center"
                            >
                                操作
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr
                            v-for="product in products"
                            :key="product?.id"
                            class="hover:bg-gray-50/50 transition-colors group"
                        >
                            <td class="px-6 py-4 align-middle">
                                <div class="flex justify-center">
                                    <div
                                        class="w-16 h-16 rounded border border-gray-100 overflow-hidden bg-gray-50"
                                    >
                                        <img
                                            :src="
                                                product?.images?.length
                                                    ? '/storage/' +
                                                      product?.images[0].path
                                                    : ''
                                            "
                                            class="w-full h-full object-cover"
                                        />
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <div
                                    class="text-sm font-bold text-gray-800 truncate"
                                >
                                    {{ product?.title }}
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle text-center">
                                <div
                                    class="whitespace-nowrap text-sm font-medium text-gray-700"
                                >
                                    NT$ {{ product?.price }}
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle text-center">
                                <span class="text-sm text-gray-600">{{
                                    product?.stock
                                }}</span>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <div class="flex justify-center gap-3">
                                    <router-link
                                        :to="`/admin/product/edit/${product?.id}`"
                                        class="text-gray-400 hover:text-blue-600"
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
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                            />
                                        </svg>
                                    </router-link>
                                    <button
                                        @click="RemovedProduct(product?.id)"
                                        class="text-gray-400 hover:text-[#BF0000] cursor-pointer"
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
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="md:hidden divide-y divide-gray-100">
                <div
                    v-for="product in products"
                    :key="product?.id"
                    class="p-4 flex flex-col gap-4"
                >
                    <div class="flex gap-4">
                        <div
                            class="w-20 h-20 flex-shrink-0 rounded border border-gray-100 overflow-hidden bg-gray-50"
                        >
                            <img
                                :src="
                                    product?.images?.length
                                        ? '/storage/' + product?.images[0].path
                                        : ''
                                "
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <div
                            class="flex-grow flex flex-col justify-between py-1"
                        >
                            <h2
                                class="text-sm font-bold text-gray-800 line-clamp-2 leading-relaxed"
                            >
                                {{ product?.title }}
                            </h2>
                            <div class="flex justify-between items-end">
                                <span class="text-[#BF0000] font-bold text-sm"
                                    >NT$ {{ product?.price }}</span
                                >
                                <span class="text-xs text-gray-400"
                                    >庫存: {{ product?.stock }}</span
                                >
                            </div>
                        </div>
                    </div>
                    <div class="flex border-t border-gray-50 pt-3 gap-2">
                        <router-link
                            :to="`/admin/product/edit/${product?.id}`"
                            class="flex-1"
                        >
                            <button
                                class="w-full py-2 text-sm font-medium border border-gray-200 text-gray-600 rounded-sm hover:bg-gray-50 transition-colors"
                            >
                                編輯商品
                            </button>
                        </router-link>
                        <button
                            @click="DeleteProduct(product?.id)"
                            class="flex-1 py-2 text-sm font-medium border border-red-50 text-red-600 rounded-sm hover:bg-red-50 transition-colors"
                        >
                            刪除商品
                        </button>
                    </div>
                </div>
            </div>

            <div
                v-if="isLoading"
                class="py-12 border-b border-gray-50 flex flex-col items-center justify-center"
            >
                <div
                    class="h-7 w-7 animate-spin rounded-full border-2 border-solid border-[#BF0000] border-r-transparent"
                ></div>
                <p class="text-xs text-gray-400 mt-3 font-medium tracking-wide">
                    正在載入商品資料...
                </p>
            </div>

            <div
                v-if="!isLoading && products.length === 0"
                class="py-20 text-center"
            >
                <p class="text-gray-400 text-sm">目前尚無刊登商品</p>
            </div>
        </div>

        <!-- <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="transform scale-95 opacity-0"
            enter-to-class="transform scale-100 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="transform scale-100 opacity-100"
            leave-to-class="transform scale-95 opacity-0"
        >
            <div
                v-if="showDeleteModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
            >
                <div
                    class="bg-white p-6 md:p-8 max-w-sm w-full rounded-sm shadow-xl border border-gray-100"
                >
                    <h3 class="text-lg font-bold text-gray-800 mb-2">
                        確認刪除
                    </h3>
                    <p class="text-sm text-gray-500 mb-8">
                        您確定要移除這項商品嗎？此動作將無法復原。
                    </p>
                    <div
                        class="flex flex-col-reverse md:flex-row justify-end gap-3"
                    >
                        <button
                            @click="CancelDelete"
                            class="w-full md:w-auto px-5 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors cursor-pointer"
                        >
                            取消
                        </button>
                        <button
                            @click="HandleDeleteProduct"
                            class="w-full md:w-auto bg-[#BF0000] text-white px-6 py-2 rounded-sm text-sm font-bold hover:bg-[#990000] transition-all active:scale-95 cursor-pointer"
                        >
                            確認刪除
                        </button>
                    </div>
                </div>
            </div>
        </Transition> -->

        <ConfirmModel
            v-model:open="modalConfigs.open"
            :title="modalConfigs.title"
            :content="modalConfigs.content"
            @confirm="modalConfigs.confirm"
        />
    </main>
</template>

<script setup>
import { onMounted, onUnmounted, reactive, ref } from "vue";
import { AuthStore } from "../../store/auth";
import ConfirmModel from "../../components/ConfirmModel.vue";
import axios from "axios";

const auth = AuthStore();
const httpHeaders = reactive({
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
});

//#region 頁面管理
const currentPage = ref(1);
const lastPage = ref(1);
const isLoading = ref(false);

const FetchProducts = async (page = 1) => {
    if (isLoading.value || (page > lastPage.value && page !== 1)) return;

    isLoading.value = true;

    try {
        const [res] = await Promise.all([
            axios.get(`/api/shop/products/page/${page}`, httpHeaders),
            RunLoading(500),
        ]);
        // 如果是第一頁就直接賦值，否則用解構賦值合併舊資料
        if (page === 1) {
            products.value = res.data.data;
        } else {
            products.value = [...products.value, ...res.data.data];
        }

        currentPage.value = res.data.current_page;
        lastPage.value = res.data.last_page;

        // console.log(toRaw(products.value));
    } catch (err) {
        console.log(err);
    } finally {
        isLoading.value = false;
    }
};
// 監聽捲動事件
const HandleScroll = () => {
    const scrollHeight = document.documentElement.scrollHeight;
    const scrollTop = document.documentElement.scrollTop;
    const clientHeight = document.documentElement.clientHeight;

    // 距離底部剩下 100px 時觸發加載
    if (scrollTop + clientHeight >= scrollHeight - 100) {
        if (currentPage.value < lastPage.value) {
            FetchProducts(currentPage.value + 1);
        }
    }
};

const RunLoading = (ms) => {
    isLoading.value = true;
    return new Promise((resolve) => {
        setTimeout(() => {
            resolve();
        }, ms);
    });
};
//#endregion

const products = ref([]);

const modalConfigs = ref({
    open: false,
    title: "",
    content: "",
    confirm: null,
});
const removedProductID = ref(null);
const RemovedProduct = (productID) => {
    removedProductID.value = productID;
    modalConfigs.value.open = true;
    modalConfigs.value.title = "移除商品確認";
    modalConfigs.value.content = "您確定要移除這項商品嗎？此動作將無法復原。";
    modalConfigs.value.confirm = () => HandleRemovedProduct();
};

const HandleRemovedProduct = async () => {
    try {
        await axios.delete(
            `/api/product/delete/${removedProductID.value}`,
            httpHeaders,
        );
        products.value = products.value.filter(
            (p) => p.id !== removedProductID.value,
        );
    } catch (err) {
        console.log(err);
    }
};

onMounted(async () => {
    FetchProducts(); // 初始載入
    window.addEventListener("scroll", HandleScroll);
});

onUnmounted(() => {
    window.removeEventListener("scroll", HandleScroll);
});
</script>
