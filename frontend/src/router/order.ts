import { RouteRecordRaw } from "vue-router";

import Create from "@/views/order/Create.vue";
import ListUser from "@/views/order/ListUser.vue";
import OrderDetail from "@/views/order/OrderDetail.vue";
import ListManagement from "@/views/order/ListManagement.vue";
import OrderDetailManagement from "@/views/order/OrderDetailManagement.vue";
import Sales from "@/views/order/Sales.vue";
import OrderDetailSales from "@/views/order/OrderDetailSales.vue";


const orderRoutes: Array<RouteRecordRaw> = [
    {
        path: '/order/register',
        name: 'OrderRegister',
        component: Create,
        meta: { requiresAuth: true }
    },
    {
        path: '/order/user-list',
        name: 'OrderUserList',
        component: ListUser,
        meta: { requiresAuth: true }
    },
    {
        path: '/order/detail/:id',
        name: 'OrderDetail',
        component: OrderDetail,
        meta: { requiresAuth: true }
    },
    {
        path: '/order/management-list',
        name: 'OrderManagement',
        component: ListManagement,
        meta: { requiresAuth: true }
    },
    {
        path: '/order/detail-management/:id',
        name: 'OrderDetailManagement',
        component: OrderDetailManagement,
        meta: { requiresAuth: true }
    },
    {
        path: '/order/sales',
        name: 'OrderSales',
        component: Sales,
        meta: { requiresAuth: true }
    },
    {
        path: '/order/detail-sales/:id',
        name: 'OrderDetailSales',
        component: OrderDetailSales,
        meta: { requiresAuth: true }
    }
]

export default orderRoutes;