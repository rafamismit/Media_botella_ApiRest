import { RouteRecordRaw } from "vue-router";

import Create from "@/views/inventory/Create.vue";
import List from "@/views/inventory/List.vue";
import Edit from "@/views/inventory/Edit.vue";

const inventoryRoutes: Array<RouteRecordRaw> = [
    {
        path: '/purchase/register',
        name: 'PurchaseRegister',
        component: Create,
        meta: { requiresAuth: true }
    },
    {
        path: '/purchase/index',
        name: 'PurchaseIndex',
        component: List,
        meta: { requiresAuth: true }
    },
    {
        path: '/purchase/edit/:id',
        name: 'PurchaseEdit',
        component: Edit,
        meta: { requiresAuth: true }
    }
];

export default inventoryRoutes;