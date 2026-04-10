import { RouteRecordRaw } from "vue-router";

import List from "@/views/cart/List.vue";

const cartRoutes: Array<RouteRecordRaw> = [
    {
        path: '/cart/my-cart',
        name: 'Cart',
        component: List,
        meta: { requiresAuth: true }
    },
];

export default cartRoutes;