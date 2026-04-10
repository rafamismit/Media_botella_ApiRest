import { RouteRecordRaw } from "vue-router";

import List from "@/views/product/List.vue";
import Create from "@/views/product/Create.vue";
import Edit from "@/views/product/Edit.vue";

const productRoutes: Array<RouteRecordRaw> = [
    {
        path: '/product/index',
        name: 'ProductIndex',
        component: List,
        meta: { requiresAuth: true }
    },
    {
        path: '/product/register',
        name: 'ProductRegister',
        component: Create,
        meta: { requiresAuth: true }
    },
    {
        path: '/product/edit/:id',
        name: 'ProductEdit',
        component: Edit,
        meta: { requiresAuth: true }
    },
];

export default productRoutes;