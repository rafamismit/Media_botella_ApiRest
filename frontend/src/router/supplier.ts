import { RouteRecordRaw } from "vue-router";

import List from "@/views/supplier/List.vue";
import Create from "@/views/supplier/Create.vue";
import Edit from "@/views/supplier/Edit.vue";

const supplierRoutes: Array<RouteRecordRaw> = [
    {
        path: '/supplier/index',
        name: 'SupplierIndex',
        component: List,
        meta: { requiresAuth: true }
    },
    {
        path: '/supplier/register',
        name: 'SupplierRegister',
        component: Create,
        meta: { requireAuth: true }
    },
    {
        path: '/supplier/edit/:id',
        name: 'SupplierEdit',
        component: Edit,
        meta: { requireAuth: true }
    }
];

export default supplierRoutes;