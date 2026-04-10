import { RouteRecordRaw } from "vue-router";

import Search from "@/views/shop/Search.vue";
import AllProducts from "@/views/shop/AllProducts.vue";
import ProductSearch from "@/views/shop/ProductSearch.vue";
import ProductAll from "@/views/shop/ProductAll.vue";
import Categories from "@/views/shop/Categories.vue";
import ShowCategory from "@/views/shop/ShowCategory.vue";

const shopRoutes: Array<RouteRecordRaw> = [
    {
        path: '/shop/search',
        name: 'ShopSearch',
        component: Search,
        meta: { requiresAuth: true }
    },
    {
        path: '/shop/all-products',
        name: 'ShopProducts',
        component: AllProducts,
        meta: { requiresAuth: true }
    },
    {
        path: '/shop/products-search/:id',
        name: 'ShopProductSearch',
        component: ProductSearch,
        meta: { requiresAuth: true }
    },
    {
        path: '/shop/products-all/:id',
        name: 'ShopProductAll',
        component: ProductAll,
        meta: { requiresAuth: true }
    },
    {
        path: '/shop/categories',
        name: 'ShopCategories',
        component: Categories,
        meta: { requiresAuth: true }
    },
    {
        path: '/shop/categories/:category',
        name: 'ShopCategoriesProduct',
        component: ShowCategory,
        meta: { requiresAuth: true }
    }
];

export default shopRoutes;