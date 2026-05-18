<template>
    <div
        class="min-h-screen bg-[#F9F9F9] p-0 md:p-8 lg:p-12 flex justify-center items-start"
    >
        <div
            class="w-full max-w-7xl grid grid-cols-1 md:grid-cols-12 bg-white shadow-none md:shadow-lg rounded-none md:rounded-lg border-b md:border border-gray-200 overflow-hidden"
        >
            <aside
                class="col-span-1 md:col-span-3 border-b md:border-b-0 md:border-r border-gray-100 bg-white flex flex-col"
            >
                <div
                    class="p-5 md:p-6 border-b border-gray-50 flex items-center justify-between md:justify-start gap-2 bg-gray-50/50"
                >
                    <span class="text-base md:text-lg font-bold text-[#333]"
                        >會員中心</span
                    >
                </div>

                <nav
                    class="p-2 flex md:flex-col gap-1 overflow-x-auto md:overflow-x-visible no-scrollbar shrink-0 bg-white"
                >
                    <div
                        class="flex-shrink-0 md:w-full"
                        v-for="item in menuItems"
                        :key="item.name"
                        v-show="
                            auth.user?.roles?.some((role) =>
                                item.roles?.includes(role.name),
                            )
                        "
                    >
                        <button
                            @click="ToggleMenu(item.name)"
                            :class="
                                activeMenu === item.name
                                    ? 'bg-[#FDE8E8] text-[#BF0000]'
                                    : 'text-gray-600 hover:bg-gray-50'
                            "
                            class="w-full flex items-center justify-between px-4 py-2.5 md:py-3 rounded-md font-bold text-sm transition-all whitespace-nowrap"
                        >
                            <span>{{ item.displayName }}</span>
                            <svg
                                :class="{
                                    'rotate-180': activeMenu === item.name,
                                }"
                                class="hidden md:block w-4 h-4 transition-transform duration-200 ml-2"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                ></path>
                            </svg>
                        </button>

                        <div
                            v-show="activeMenu === item.name"
                            class="flex flex-col mt-1 mb-2 md:static"
                        >
                            <router-link
                                :to="'/admin/' + sub.link"
                                v-for="sub in item.subMenus"
                                :key="sub.link"
                                class="pl-4 md:pl-10 pr-4 py-2 text-xs md:text-sm text-gray-500 hover:text-[#BF0000] hover:bg-red-50/50 rounded-md transition whitespace-nowrap md:whitespace-normal"
                            >
                                {{ sub.displayName }}
                            </router-link>
                        </div>
                    </div>
                </nav>
            </aside>

            <div class="col-span-1 md:col-span-9 bg-white min-h-[60vh]">
                <router-view></router-view>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, toRaw, watch } from "vue";
import { useRoute } from "vue-router"; // 查路徑用
import { AuthStore } from "../store/auth";
import router from "../router";

const auth = AuthStore();
const route = useRoute();

const menuItems = reactive([
    {
        name: "profile",
        displayName: "個人資料",
        subMenus: [{ displayName: "編輯基本資料", link: "profile" }],
        roles: ["buyer", "seller"],
    },
    {
        name: "buyer",
        displayName: "買家中心",
        subMenus: [
            { displayName: "購物車", link: "user/cart" },
            { displayName: "收貨地址管理", link: "buyer/shipping_address" },
            { displayName: "全部訂單", link: "orders/buyer" },
            { displayName: "待付款訂單", link: "orders/buyer/1" },
            { displayName: "已出貨訂單", link: "orders/buyer/3" },
            { displayName: "待完成訂單", link: "orders/buyer/5" },
            { displayName: "已完成訂單", link: "orders/buyer/6" },
        ],
        roles: ["buyer"],
    },
    {
        name: "seller",
        displayName: "賣家中心",
        subMenus: [
            { displayName: "編輯商場資料", link: "shop/profile" },
            { displayName: "商品刊登", link: "product/create" },
            { displayName: "商品管理", link: "product/management" },
            { displayName: "全部訂單", link: "orders/seller" },
            { displayName: "待出貨訂單", link: "orders/seller/2" },
            { displayName: "已完成訂單", link: "orders/seller/6" },
        ],
        roles: ["seller"],
    },
    {
        name: "TagManagement",
        displayName: "管理標籤",
        subMenus: [
            { displayName: "新增商品標籤", link: "#" },
            { displayName: "修改商品標籤", link: "#" },
            { displayName: "刪除商品標籤", link: "#" },
        ],
        roles: ["supervisor"],
    },
]);

const activeMenu = ref("profile"); // 預設展開個人資料
const ToggleMenu = (menuName) => {
    if (activeMenu.value !== menuName) {
        activeMenu.value = menuName;
        localStorage.setItem("menuKey", menuName);
    }
};

const HasRole = () => {
    const has = auth.user?.roles?.some((roleA) =>
        menuItems.some((roleB) => roleB.name === roleA.name),
    );
};

watch(
    () => auth.token,
    (value) => {
        if (!value || value === null) router.push("/login");
    },
);

onMounted(() => {
    HasRole();
    SwitchToCorrectMenu();
});

const SwitchToCorrectMenu = () => {
    if (localStorage.getItem("menuKey"))
        activeMenu.value = localStorage.getItem("menuKey");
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
/* 隱藏行動端橫向捲動條但保留功能 */
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
