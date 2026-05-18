<template>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-baseline gap-4 mb-6">
                <h1 class="text-2xl font-bold text-[#BF0000]">購物車</h1>
                <span class="text-gray-500 text-sm">您的商品清單</span>
            </div>

            <div class="w-full bg-white shadow-sm border border-gray-200 mb-8">
                <div
                    class="hidden md:grid grid-cols-12 bg-gray-50 p-4 border-b border-gray-100 text-sm font-medium text-gray-600"
                >
                    <div
                        class="col-span-1 flex justify-center cursor-pointer"
                        @click="SelectedAll"
                    >
                        <input
                            type="checkbox"
                            v-model="selectedAll"
                            :checked="isAllSelected"
                            class="accent-[#BF0000] mr-1 cursor-pointer"
                        />
                        <span class="cursor-pointer select-none">全選</span>
                    </div>
                    <div class="col-span-4 text-center">商品資訊</div>
                    <div class="col-span-2 text-center">單價</div>
                    <div class="col-span-2 text-center">數量</div>
                    <div class="col-span-2 text-center">小計</div>
                    <div class="col-span-1 text-center">刪除</div>
                </div>

                <div
                    v-if="carts && carts.length > 0"
                    v-for="(item, index) in carts"
                    :key="item.productID"
                    class="grid grid-cols-1 md:grid-cols-12 p-4 items-center border-b border-gray-100 last:border-0"
                >
                    <div class="col-span-1 flex justify-center py-2 md:py-0">
                        <input
                            type="checkbox"
                            v-model="item.selected"
                            @change="SelectedItems(index)"
                            class="w-5 h-5 md:w-4 md:h-4 accent-[#BF0000] cursor-pointer"
                        />
                    </div>
                    <div class="col-span-4 flex items-center gap-4">
                        <div
                            class="w-20 h-20 bg-gray-50 shrink-0 overflow-hidden rounded-sm"
                        >
                            <img
                                :src="'/storage/' + item.productImage"
                                class="w-full h-full object-cover block"
                                alt="product image"
                            />
                        </div>
                        <router-link :to="'/product/details/' + item.productID">
                            <h3
                                class="font-bold text-gray-800 line-clamp-2 text-sm cursor-pointer hover:text-[#BF0000]"
                            >
                                {{ item.productTitle }}
                            </h3>
                        </router-link>
                    </div>

                    <div
                        class="col-span-2 text-center py-2 md:py-0 text-sm text-gray-600"
                    >
                        <span class="md:hidden text-gray-400 mr-2">單價:</span>
                        NT${{ item.productPrice }}
                    </div>

                    <div class="col-span-2 flex justify-center py-2 md:py-0">
                        <div
                            class="flex border border-gray-200 rounded-sm bg-white overflow-hidden h-8"
                        >
                            <button
                                @click="if (item.amount > 1) item.amount--;"
                                class="w-8 flex items-center justify-center border-r border-gray-200 hover:bg-gray-50 active:bg-gray-100 disabled:opacity-30 transition-colors cursor-pointer"
                                :disabled="item.amount <= 1"
                            >
                                <span class="text-lg leading-none">-</span>
                            </button>

                            <input
                                type="text"
                                v-model.number="item.amount"
                                class="w-10 text-center border-none outline-none focus:ring-0 p-0 m-0 bg-transparent text-sm"
                                @input="AmountInput(index)"
                            />

                            <button
                                @click="item.amount++"
                                class="w-8 flex items-center justify-center border-l border-gray-200 hover:bg-gray-50 active:bg-gray-100 disabled:opacity-30 transition-colors cursor-pointer"
                                :disabled="item.amount >= item.productStock"
                            >
                                <span class="text-lg leading-none">+</span>
                            </button>
                        </div>
                    </div>

                    <div
                        class="col-span-2 text-center py-2 md:py-0 font-bold text-[#BF0000]"
                    >
                        <span class="md:hidden text-gray-400 mr-2">小計:</span>
                        NT${{ item.totalPrice }}
                    </div>

                    <div class="col-span-1 text-center py-2 md:py-0">
                        <!-- <button
                            @click="RemoveProductConfirm(item.productID, index)"
                            class="text-gray-400 hover:text-red-600 transition-colors p-2 cursor-pointer"
                            title="刪除商品"
                        > -->
                        <button
                            @click="
                                ConfirmRemoveCart(
                                    '購物車商品刪除確認',
                                    `提醒您，商品刪除無法復原\n確定要刪除【${item.productTitle} 嗎?`,
                                    () => HandleRemoveProduct(item.productID),
                                )
                            "
                            class="text-gray-400 hover:text-red-600 transition-colors p-2 cursor-pointer"
                            title="刪除商品"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 mx-auto"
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
                </div>

                <div
                    v-else
                    class="w-full bg-white shadow-sm border border-gray-200 mb-8 py-20 px-4"
                >
                    <div
                        class="flex flex-col items-center justify-center text-center"
                    >
                        <div
                            class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-6"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-12 h-12 text-gray-300"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                                />
                            </svg>
                        </div>

                        <h2 class="text-xl font-bold text-gray-800 mb-2">
                            購物車內目前沒有商品喔！
                        </h2>
                        <p class="text-gray-500 mb-8">
                            趕快去挑選一些心儀的商品填滿它吧
                        </p>
                    </div>
                </div>
            </div>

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
                            @click="CreateOrder"
                            class="bg-[#BF0000] text-white px-4 py-2 text-base font-bold rounded-sm shadow-md hover:brightness-110 active:scale-95 transition-all cursor-pointer"
                        >
                            前往結帳
                        </button>
                    </div>
                </div>
            </div>
            <!-- 結帳區塊 -->

            <ConfirmModel
                v-model:open="modalConfigs.isOpen"
                @confirm="modalConfigs.confirm"
                :title="modalConfigs.title"
                :content="modalConfigs.content"
            />

            <Toast ref="toast" />
        </div>
    </div>
</template>

<script setup>
import axios from "axios";
import { computed, onMounted, ref, watch } from "vue";
import { AuthStore } from "../../store/auth";
import ConfirmModel from "../../components/ConfirmModel.vue";
import router from "../../router";
import Toast from "../../components/Toast.vue";
import { CartStore } from "../../store/cart";

const cartStore = CartStore();
const auth = AuthStore();
const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};

const toast = ref(null);

const modalConfigs = ref({
    isOpen: false,
    title: "",
    content: "",
    confirm: null,
});

//#region 刪除商品
const removedProductIndex = ref(-1);
const ConfirmRemoveCart = (title, content, toDo) => {
    modalConfigs.value.isOpen = true;
    modalConfigs.value.title = title;
    modalConfigs.value.content = content;
    modalConfigs.value.confirm = toDo;
};
const HandleRemoveProduct = async (productID, productIndex) => {
    removedProductIndex.value = productIndex;
    try {
        const res = await axios.delete(
            `/api/user/cart/remove/${productID}`,
            httpHeaders,
        );
        toast.value.Show(res.data);
        carts.value.splice(removedProductIndex, 1);
    } catch (err) {
        console.log(err);
    } finally {
        ResetRemovedConfig();
    }
};
const ResetRemovedConfig = () => {
    removedProductIndex.value = -1;
};
//#endregion

const AmountInput = (index) => {
    const product = carts.value[index];
    product.amount = String(product.amount).replace(/[^0-9]/g, 0);
    if (product.amount > product.productStock)
        product.amount = product.productStock;
};

//#region 選取框
const isAllSelected = computed(() => {
    return carts.value.length > 0 && carts.value.every((item) => item.selected);
});
const selectedAll = ref(null);
const SelectedAll = () => {
    selectedAll.value = !selectedAll.value;
    carts.value.forEach((item) => {
        item.selected = selectedAll.value;
        if (selectedAll.value) {
            orderedItems.value.push(item);
            cartStore.AddSelectedItem(item.productID);
        } else {
            orderedItems.value = [];
            cartStore.RemoveSelectedItem(item.productID);
        }
    });
};
const SelectedItems = (index) => {
    const item = carts.value[index];
    const checked = item.selected;
    if (checked) {
        cartStore.AddSelectedItem(item.productID);
        if (!orderedItems.value.some((i) => i.productID === item.productID))
            orderedItems.value.push(item);
    } else {
        cartStore.RemoveSelectedItem(item.productID);
        if (orderedItems.value.some((i) => i.productID === item.productID))
            orderedItems.value = orderedItems.value.filter(
                (i) => i.productID !== item.productID,
            );
    }
};
const InitOrderedItems = () => {
    orderedItems.value = carts.value.filter((p) => p.selected);
};
//#endregion

//#region 送出訂單區塊
const orderedItems = ref([]);
const CreateOrder = async () => {
    if (orderedItems.value.length === 0) {
        toast.value.Show("目前沒有商品可以結帳喔", true);
        return;
    }
    try {
        const res = await axios.post(
            "/api/order/create",
            { items: orderedItems.value },
            httpHeaders,
        );
        orderedItems.value.forEach((item) =>
            cartStore.RemoveSelectedItem(item.productID),
        );
        router.push(`/admin/orders/buyer`);
    } catch (err) {
        if (err.response.status == 400)
            toast.value.Show(err.response.data, true);
        console.log(err.response);
    }
};
//#endregion

const carts = ref([]);
const totalPrice = computed(() => {
    // 累加值 (sum)：上一次執行完函式後回傳的結果
    // 當前元素 (item)：陣el中現在輪到的那個物件
    // 第二個參數為預設值 0
    return orderedItems.value.reduce((sum, item) => sum + item.totalPrice, 0);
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
    res.data.forEach((data) => {
        carts.value.push({
            cartsID: data.id,
            productID: data.product.id,
            productTitle: data.product.title,
            productImage: data.product.images[0].path,
            productPrice: data.product.price,
            productStock: data.product.stock,
            shop_id: data.product.shop_id,
            amount: data.amount,
            totalPrice: data.product.price * data.amount_at_added,
            selected: false,
        });
    });

    // 讀取store中留存的勾選設定(登出時會清空)
    carts.value = carts.value.map((product) => ({
        ...product,
        selected: cartStore.selectedItemsInCart.includes(product.productID),
    }));

    const productID = window.history.state.productID;
    if (productID) {
        carts.value = carts.value.map(
            (product) =>
                product.productID === productID
                    ? { ...product, selected: true }
                    : product,
            cartStore.AddSelectedItem(productID),
        );
    }

    InitOrderedItems();
});
</script>
